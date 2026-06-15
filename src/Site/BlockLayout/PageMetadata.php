<?php declare(strict_types=1);

namespace Sharing\Site\BlockLayout;

use Laminas\Form\Element\Textarea;
use Laminas\View\Renderer\PhpRenderer;
use Omeka\Api\Representation\SitePageBlockRepresentation;
use Omeka\Api\Representation\SitePageRepresentation;
use Omeka\Api\Representation\SiteRepresentation;
use Omeka\Form\Element\Asset as AssetElement;
use Omeka\Site\BlockLayout\AbstractBlockLayout;

/**
 * Per-page sharing/SEO metadata.
 *
 * Site pages have no native description or image, so this block lets editors
 * set them per page. The block produces no visible output; the data is read by
 * \Sharing\Module::addOpenGraphHeadMeta() and emitted into the document head.
 */
class PageMetadata extends AbstractBlockLayout
{
    public function getLabel()
    {
        return 'Page metadata'; // @translate
    }

    public function form(
        PhpRenderer $view,
        SiteRepresentation $site,
        SitePageRepresentation $page = null,
        SitePageBlockRepresentation $block = null
    ) {
        $data = $block ? $block->data() : [];

        $description = new Textarea('o:block[__blockIndex__][o:data][description]');
        $description
            ->setOptions([
                'label' => 'Description', // @translate
                'info' => 'Sets the page’s meta description and og:description for search engines and social sharing. Aim for under ~160 characters.', // @translate
            ])
            ->setAttributes([
                'rows' => 4,
                'value' => $data['description'] ?? '',
            ]);

        $ogImage = new AssetElement('o:block[__blockIndex__][o:data][og_image]');
        $ogImage
            ->setOptions([
                'label' => 'Sharing image', // @translate
                'info' => 'Optional image (og:image) shown when this page is shared on social media. Overrides the image Omeka would otherwise select automatically.', // @translate
            ])
            ->setAttributes([
                'value' => $data['og_image'] ?? '',
            ]);

        $html = '<p>'
            . $view->translate('This block sets sharing and search-engine metadata for the page. It produces no visible output on the page itself.') // @translate
            . '</p>';
        $html .= $view->formRow($description);
        $html .= $view->formRow($ogImage);

        return $html;
    }

    public function render(PhpRenderer $view, SitePageBlockRepresentation $block)
    {
        // Metadata is injected into the document head by the module; the block
        // renders nothing in the page body.
        return '';
    }
}
