<?php

use App\Actions\Newsletter\CleanNewsletterHtml;

/**
 * Wrap content in the outline of a Mailchimp email, with its preheader and footer.
 */
function mailchimpEmail(string $content): string
{
    return <<<HTML
        <!doctype html>
        <html>
        <head><title>October</title><style>p { color: red; }</style></head>
        <body>
            <span class="mcnPreviewText" style="display:none">Preview text</span>
            <table id="templatePreheader"><tr><td><a href="https://us21.campaign-archive.com/?u=1&id=2">View this email in your browser</a></td></tr></table>
            <table width="600" style="border:0"><tr><td valign="top" style="padding:9px">{$content}</td></tr></table>
            <table id="templateFooter"><tr><td>Copyright © *|CURRENT_YEAR|* Epping at the Movies<br>
                <a href="https://eppingatthemovies.us21.list-manage.com/unsubscribe?u=1">Unsubscribe</a></td></tr></table>
        </body>
        </html>
        HTML;
}

it('keeps the content and flattens the email layout', function () {
    $html = (new CleanNewsletterHtml)(mailchimpEmail(
        '<h1 style="color:red">October at the movies</h1><p>This month: <strong>Jaws</strong>. <a href="https://eppingatthemovies.com/films/jaws" target="_blank" style="color:blue">Book now</a></p>'
        .'<img src="https://mcusercontent.com/poster.jpg" alt="Jaws poster" width="564" style="max-width:100%">'
    ));

    expect($html)
        ->toContain('<h1>October at the movies</h1>')
        ->toContain('<strong>Jaws</strong>')
        ->toContain('<a href="https://eppingatthemovies.com/films/jaws">Book now</a>')
        ->toContain('<img src="https://mcusercontent.com/poster.jpg" alt="Jaws poster" width="564">')
        ->not->toContain('<table')
        ->not->toContain('style=')
        ->not->toContain('target=');
});

it('removes the preheader, footer and links meant only for the recipient', function () {
    $html = (new CleanNewsletterHtml)(mailchimpEmail(
        '<p>Hello</p><p><a href="https://eppingatthemovies.us21.list-manage.com/profile?u=1">Update your preferences</a></p><p><a href="*|FORWARD|*">Forward</a></p>'
    ));

    expect($html)
        ->toContain('<p>Hello</p>')
        ->not->toContain('Preview text')
        ->not->toContain('View this email')
        ->not->toContain('Unsubscribe')
        ->not->toContain('Copyright')
        ->not->toContain('preferences')
        ->not->toContain('Forward');
});

it('removes scripts, event handlers, unsafe links and tracking pixels', function () {
    $html = (new CleanNewsletterHtml)(mailchimpEmail(
        '<p onclick="alert(1)">Hi</p><script>alert(2)</script><iframe src="https://example.com"></iframe>'
        .'<p><a href="javascript:alert(3)">Click</a></p>'
        .'<img src="https://eppingatthemovies.us21.list-manage.com/track/open.php?u=1" width="1" height="1">'
        .'<img src="data:image/png;base64,AAAA" alt="Inline">'
    ));

    expect($html)
        ->toContain('<p>Hi</p>')
        ->toContain('<a>Click</a>')
        ->not->toContain('alert')
        ->not->toContain('iframe')
        ->not->toContain('track/open')
        ->not->toContain('data:');
});

it('greets readers without a name and drops other unrendered merge tags', function () {
    $html = (new CleanNewsletterHtml)(mailchimpEmail('<p>Hi *|FNAME|*, see you on *|DATE:j F|*!</p>'));

    expect($html)->toContain('<p>Hi there, see you on !</p>');
});
