<?php

namespace Automatio\Statamic;

use Automatio\AutomatioException;
use Automatio\Markdown;
use Illuminate\Support\Str;
use Statamic\Contracts\Entries\Entry as EntryContract;
use Statamic\Facades\Collection;
use Statamic\Facades\Entry;
use Statamic\Facades\Site;
use Statamic\Facades\User;
use Statamic\Fieldtypes\Bard;
use Statamic\Fieldtypes\Bard\Augmentor;
use Statamic\Fieldtypes\Markdown as MarkdownField;

/**
 * Saves an article as an unpublished entry, in the form its field keeps.
 */
class EntryDraft
{
    /** @return array{url: string, message: string} */
    public function save(string $title, string $html, string $markdown): array
    {
        $handle = config('statamic-automatio.collection');
        $collection = Collection::findByHandle($handle);
        if (! $collection) {
            throw new AutomatioException("The collection {$handle} does not exist. Check AUTOMATIO_COLLECTION.", 400);
        }
        if (User::current()->cannot('create', [EntryContract::class, $collection])) {
            throw new AutomatioException('You may not make entries in this collection.', 403);
        }
        $name = config('statamic-automatio.field');
        $field = $collection->entryBlueprint()->field($name);
        if (! $field) {
            throw new AutomatioException("The entries of this collection have no field {$name}. Check AUTOMATIO_FIELD.", 400);
        }
        // A field can run Antlers in its content. A zero width space between two braces keeps
        // {{ }} in an answer as text.
        $html = preg_replace('/\{(?=\{)/', "{\u{200B}", $html);
        $markdown = preg_replace('/\{(?=\{)/', "{\u{200B}", $markdown);
        $title = preg_replace('/\{(?=\{)/', "{\u{200B}", $title);
        $type = $field->fieldtype();
        $content = match (true) {
            $type instanceof Bard && ! $type->config('save_html') => (new Augmentor($type))->renderHtmlToProsemirror($html)['content'] ?? [],
            $type instanceof Bard => $html,
            $type instanceof MarkdownField => Markdown::clean($markdown),
            default => strip_tags(html_entity_decode($html, ENT_QUOTES)),
        };

        $entry = Entry::make()
            ->collection($collection)
            ->locale(Site::selected()->handle())
            ->slug(Str::slug($title).'-'.Str::lower(Str::random(4)))
            ->published(false)
            ->data(['title' => $title, $name => $content]);
        if ($collection->dated()) {
            $entry->date(now());
        }
        $entry->updateLastModified(User::current())->save();

        return ['url' => $entry->editUrl(), 'message' => 'Saved as a draft.'];
    }
}
