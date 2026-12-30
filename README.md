# Automatio Research for Statamic

Research in the Control Panel. The addon adds a "Research" utility where the [Automatio](https://automatio.ai) agent can:

- **Research a question**: it searches the web, opens pages and answers with the sources.
- **Write a draft**: an article about your topic. One click saves it as an unpublished entry.
- **Check a text**: which statements do public sources confirm or contradict?
- **Read a page**: the text of one public page.

It is for editors who research on the web before they write. It needs an API key of an Automatio account; each use spends credits of that account.

![The research utility](docs/panel.png)

## Install

```bash
composer require automatio/statamic-automatio
```

Tested in a browser with Statamic 6 on PHP 8.4 and Statamic 5 on PHP 8.3. It works with Core and Pro.

## Set up

1. Make an API key at [automatio.ai/integrations](https://automatio.ai/integrations?tab=api-keys). Switch on agent runs for it and give it a credit limit. New accounts start with 1,000 free credits, without a card.
2. Add it to `.env`, with the collection that takes the drafts:

```
AUTOMATIO_API_KEY=aut_...
AUTOMATIO_COLLECTION=articles
AUTOMATIO_FIELD=content
```

`AUTOMATIO_FIELD` is the field that takes the article: Bard, Markdown or a text field. `content` is used when you leave it out. Without a collection, answers can only be copied.

3. Open **Utilities > Research**. With Pro, give the roles that may use it the permission "Research" under Utilities. Saving a draft also needs the permission to create entries in the collection.

A person can read only the tasks they started.

## Good to know

- A task takes from ten seconds to several minutes. The browser asks for the result every few seconds, and you can leave the page and come back.
- What you type in the utility is sent to automatio.ai, nothing else from your site. See the [privacy policy](https://automatio.ai/privacy). Prices are in the [API documentation](https://automatio.ai/api-docs).
- An AI writes the answers. Check the sources before you publish. HTML in an answer is saved as text.

MIT licence. Questions: support@automatio.ai
