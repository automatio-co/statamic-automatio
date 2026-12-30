<div style="padding: 1.5rem 0">
    <p style="margin-bottom: 1rem">The agent searches the web, opens pages and writes the answer with its sources. Each use spends credits of the site's Automatio key.</p>
    <div class="automatio-section" data-automatio-desk data-url="{{ cp_route('utilities.automatio.desk') }}" data-fields="{{ json_encode(['_token' => csrf_token()]) }}" @if ($draft) data-draft="1" @endif></div>
</div>
