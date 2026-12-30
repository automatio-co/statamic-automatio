// Works the addon in a real Statamic with a real browser. See .github/workflows/tests.yml.
import assert from "node:assert/strict";
import { chromium } from "playwright";
import { checkDesk, saveTemplateDraft } from "../automatio-php/testing/desk-check.mjs";
import { readdirSync, readFileSync } from "node:fs";

const base = process.env.SITE ?? "http://127.0.0.1:8080";
const browser = await chromium.launch();

async function signIn(email) {
  const page = await (await browser.newContext({ viewport: { width: 1360, height: 900 } })).newPage();
  page.on("pageerror", (error) => console.log("page error:", error.message.slice(0, 300)));
  await page.goto(`${base}/cp/auth/login`);
  await page.locator('input[name="email"]').fill(email);
  await page.locator('input[name="password"]').fill("Test-password-1");
  await page.locator('button[type="submit"]').first().click();
  await page.waitForURL((url) => !url.pathname.includes("login"));
  // The test uses the trial of Statamic Pro, because the free edition has one user only.
  await page.getByRole("button", { name: "Snooze" }).click({ timeout: 6000 }).catch(() => {});
  return page;
}

const post = (page, token) =>
  page.evaluate(async (token) => {
    const response = await fetch("/cp/utilities/automatio/desk", {
      method: "POST",
      headers: { accept: "application/json", "X-Requested-With": "XMLHttpRequest" },
      body: new URLSearchParams({ do: "read", text: "https://example.com", _token: token }),
    });
    return [response.status, await response.text()];
  }, token);
const token = (page) => page.evaluate(() => window.StatamicConfig?.csrfToken ?? window.Statamic?.$config.get("csrfToken"));

let page;
try {
  page = await signIn("boss@example.com");
  // Through the navigation, which loads the page without a page load in Statamic 6.
  await page.getByRole("link", { name: "Utilities" }).first().click();
  await page.getByRole("link", { name: "Research" }).first().click();
  await page.locator(".automatio-desk__text").waitFor();
  const saved = await checkDesk(page, { shot: "shots/panel.png" });
  // A field can run Antlers, so no saved text holds two braces in a row.
  await saveTemplateDraft(page);
  const folder = "/tmp/site/content/collections/articles";
  const stored = readdirSync(folder).map((name) => readFileSync(`${folder}/${name}`, "utf8")).find((text) => text.includes("Marks:"));
  assert.ok(stored.includes("7*7"), stored);
  assert.ok(!stored.includes("{{"), `Antlers would run: ${stored}`);
  assert.match(saved.message, /Saved as a draft/);
  const mine = await token(page);
  assert.match((await post(page, mine))[1], /for examples/);
  // A request that another site makes in the person's browser has no token and is refused.
  const forged = await page.request.post(`${base}/cp/utilities/automatio/desk`, { headers: { "Sec-Fetch-Site": "cross-site", Origin: "https://example.org" }, form: { do: "read", text: "https://example.com" } });
  assert.equal(forged.status(), 419);

  await page.goto(saved.url);
  await page.getByText("moves heat instead").first().waitFor();
  assert.equal(await page.locator(".bard-content h2, .ProseMirror h2").count(), 2);
  await page.waitForTimeout(800);
  await page.screenshot({ path: "shots/draft.png" });

  // Without the permission: no navigation item and no answer.
  const reader = await signIn("reader@example.com");
  await reader.getByRole("link", { name: "Collections" }).first().waitFor();
  assert.equal(await reader.getByRole("link", { name: "Research" }).count(), 0);
  const [status, text] = await post(reader, await token(reader));
  assert.ok(status !== 200 || !text.includes("for examples"), `${status} ${text}`);
  assert.ok([401, 403].includes(status), `${status} ${text.slice(0, 200)}`);
  console.log("The addon works in Statamic.");
} catch (error) {
  await page?.screenshot({ path: "shots/error.png" });
  throw error;
} finally {
  await browser.close();
}
