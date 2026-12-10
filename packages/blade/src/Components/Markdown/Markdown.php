<?php

namespace Jetcar\Jds\Components\Markdown;

use DOMDocument;
use DOMElement;
use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentSlot;
use Illuminate\View\ComponentAttributeBag;
use Jetcar\Jds\Components\CodeBlock\CodeHighlight;
use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\GithubFlavoredMarkdownExtension;
use League\CommonMark\MarkdownConverter;

class Markdown extends Component
{
    public bool $streamLayout = false;
    public readonly string $reference;

    public function __construct(public ?string $content = null, public bool $isStreaming = false, public bool $animated = false, public string $caret = 'none', public bool $repairIncomplete = false)
    {
        $this->reference = 'jds-markdown-'.Str::uuid();
    }

    public function source(ComponentSlot $slot): string
    {
        return $this->content ?? html_entity_decode($slot->toHtml(), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    public function html(string $source): HtmlString
    {
        $environment = Environment::createCommonMarkEnvironment();
        $environment->addExtension(new GithubFlavoredMarkdownExtension());
        $environment->mergeConfig(['html_input' => 'strip', 'allow_unsafe_links' => false]);
        $converter = new MarkdownConverter($environment);
        $html = (string) $converter->convert($source);
        if ($html === '') return new HtmlString('');
        $doc = new DOMDocument();
        $before = libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="utf-8" ?><div id="markdown-root">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($before);
        foreach (iterator_to_array($doc->getElementsByTagName('code')) as $code) {
            if ($code->parentNode->nodeName !== 'pre') {
                $code->setAttribute('class', 'jds-markdown__inline-code');
                continue;
            }
            preg_match('/language-([\w+-]+)/', $code->getAttribute('class'), $match);
            $language = $match[1] ?? 'plaintext';
            $raw = preg_replace('/\n$/', '', $code->textContent);
            $highlighted = CodeHighlight::render($raw, $language);
            $id = $this->reference.'-code-'.bin2hex(random_bytes(4));
            $button = view('jds::components.code-block.copy-button', ['attributes' => new ComponentAttributeBag(), 'code' => $raw])->render();
            $replacement = '<div class="jds-code-block" data-slot="code-block"><div class="jds-code-block__header" data-slot="code-block-header"><span class="jds-markdown__code-language">'.e($language).'</span>'.$button.'</div><div id="'.$id.'" class="jds-code-block__code" data-slot="code-block-code" data-language="'.e($language).'" data-code-theme="auto" tabindex="0" role="region" aria-label="Code"><pre><code>'.$highlighted.'</code></pre></div></div>';
            $fragment = new DOMDocument();
            @$fragment->loadHTML('<?xml encoding="utf-8" ?>'.$replacement, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
            $code->parentNode->parentNode->replaceChild($doc->importNode($fragment->documentElement, true), $code->parentNode);
        }
        $root = $doc->getElementById('markdown-root');
        $output = '';
        foreach (iterator_to_array($root->childNodes) as $node) {
            if ($node instanceof DOMElement) $output .= '<div class="jds-markdown__block" data-markdown-block>'.$doc->saveHTML($node).'</div>';
        }
        return new HtmlString($output);
    }

    public function render(): View { return view('jds::components.markdown.markdown'); }
}
