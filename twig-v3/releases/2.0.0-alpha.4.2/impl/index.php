<?php

namespace App\Twig\Components;

class ComponentRegistry
{
  public static function getComponents(): array
  {
    return [
      'fr-button' => 'dsfr/component/action/button/fr-button.html.twig',
      'fr-button-appearance' =>
        'dsfr/component/action/button/button-appearance/fr-button-appearance.html.twig',
      'fr-button-close' =>
        'dsfr/component/action/button/button-close/fr-button-close.html.twig',
      'fr-button-dropdown' =>
        'dsfr/component/action/button/button-dropdown/fr-button-dropdown.html.twig',
      'fr-button-link-external' =>
        'dsfr/component/action/button/button-link-external/fr-button-link-external.html.twig',
      'fr-button-link-internal' =>
        'dsfr/component/action/button/button-link-internal/fr-button-link-internal.html.twig',
      'fr-button-link-standard' =>
        'dsfr/component/action/button/button-link-standard/fr-button-link-standard.html.twig',
      'fr-button-transcription' =>
        'dsfr/component/action/button/button-transcription/fr-button-transcription.html.twig',
      'fr-button-group' =>
        'dsfr/component/action/button-group/fr-button-group.html.twig',
      'fr-download' => 'dsfr/component/action/download/fr-download.html.twig',
      'fr-card' => 'dsfr/component/cards/card/fr-card.html.twig',
      'fr-card-part-header-icon' =>
        'dsfr/component/cards/card/card-part-header/card-part-header-icon/fr-card-part-header-icon.html.twig',
      'fr-card-part-header-img' =>
        'dsfr/component/cards/card/card-part-header/card-part-header-img/fr-card-part-header-img.html.twig',
      'fr-card-part-header-pictogram' =>
        'dsfr/component/cards/card/card-part-header/card-part-header-pictogram/fr-card-part-header-pictogram.html.twig',
      'fr-card-part-lead' =>
        'dsfr/component/cards/card/card-part-lead/fr-card-part-lead.html.twig',
      'fr-card-part-lead-external' =>
        'dsfr/component/cards/card/card-part-lead/card-part-lead-external/fr-card-part-lead-external.html.twig',
      'fr-card-part-lead-internal' =>
        'dsfr/component/cards/card/card-part-lead/card-part-lead-internal/fr-card-part-lead-internal.html.twig',
      'fr-card-part-metadata' =>
        'dsfr/component/cards/card/card-part-metadata/fr-card-part-metadata.html.twig',
      'fr-card-part-metadata-group' =>
        'dsfr/component/cards/card/card-part-metadata-group/fr-card-part-metadata-group.html.twig',
      'fr-card-download' =>
        'dsfr/component/cards/card-download/fr-card-download.html.twig',
      'fr-accordion' =>
        'dsfr/component/disclosure/accordion/fr-accordion.html.twig',
      'fr-accordion-item' =>
        'dsfr/component/disclosure/accordion/accordion-item/fr-accordion-item.html.twig',
      'fr-dialog' => 'dsfr/component/disclosure/dialog/fr-dialog.html.twig',
      'fr-dropdown' =>
        'dsfr/component/disclosure/dropdown/fr-dropdown.html.twig',
      'fr-modal' => 'dsfr/component/disclosure/modal/fr-modal.html.twig',
      'fr-avatar' => 'dsfr/component/editorial/avatar/fr-avatar.html.twig',
      'fr-checkbox' => 'dsfr/component/input/checkbox/fr-checkbox.html.twig',
      'fr-checkbox-group' =>
        'dsfr/component/input/checkbox-group/fr-checkbox-group.html.twig',
      'fr-feedback' => 'dsfr/component/input/feedback/fr-feedback.html.twig',
      'fr-feedback-group' =>
        'dsfr/component/input/feedback-group/fr-feedback-group.html.twig',
      'fr-fieldset' => 'dsfr/component/input/fieldset/fr-fieldset.html.twig',
      'fr-input-text' =>
        'dsfr/component/input/input-text/fr-input-text.html.twig',
      'fr-radio' => 'dsfr/component/input/radio/fr-radio.html.twig',
      'fr-radio-group' =>
        'dsfr/component/input/radio-group/fr-radio-group.html.twig',
      'fr-select' => 'dsfr/component/input/select/fr-select.html.twig',
      'fr-textarea' => 'dsfr/component/input/textarea/fr-textarea.html.twig',
      'fr-cell' => 'dsfr/component/layout/cell/fr-cell.html.twig',
      'fr-container' =>
        'dsfr/component/layout/container/fr-container.html.twig',
      'fr-footer' => 'dsfr/component/layout/footer/fr-footer.html.twig',
      'fr-footer-part-fat' =>
        'dsfr/component/layout/footer/footer-part-fat/fr-footer-part-fat.html.twig',
      'fr-footer-part-fat-list' =>
        'dsfr/component/layout/footer/footer-part-fat-list/fr-footer-part-fat-list.html.twig',
      'fr-footer-part-identity' =>
        'dsfr/component/layout/footer/footer-part-identity/fr-footer-part-identity.html.twig',
      'fr-footer-part-legal' =>
        'dsfr/component/layout/footer/footer-part-legal/fr-footer-part-legal.html.twig',
      'fr-footer-part-partners' =>
        'dsfr/component/layout/footer/footer-part-partners/fr-footer-part-partners.html.twig',
      'fr-grid' => 'dsfr/component/layout/grid/fr-grid.html.twig',
      'fr-identity' => 'dsfr/component/layout/identity/fr-identity.html.twig',
      'fr-stack' => 'dsfr/component/layout/stack/fr-stack.html.twig',
      'fr-visual' => 'dsfr/component/media/visual/fr-visual.html.twig',
      'fr-breadcrumb' =>
        'dsfr/component/navigation/breadcrumb/fr-breadcrumb.html.twig',
      'fr-breadcrumb-item' =>
        'dsfr/component/navigation/breadcrumb-item/fr-breadcrumb-item.html.twig',
      'fr-card-nav' =>
        'dsfr/component/navigation/card-nav/fr-card-nav.html.twig',
      'fr-link-external' =>
        'dsfr/component/navigation/link/link-external/fr-link-external.html.twig',
      'fr-link-internal' =>
        'dsfr/component/navigation/link/link-internal/fr-link-internal.html.twig',
      'fr-link-standard' =>
        'dsfr/component/navigation/link/link-standard/fr-link-standard.html.twig',
      'fr-link-group' =>
        'dsfr/component/navigation/link-group/fr-link-group.html.twig',
      'fr-skip-link' =>
        'dsfr/component/navigation/skip-link/fr-skip-link.html.twig',
      'fr-skip-link-item' =>
        'dsfr/component/navigation/skip-link/skip-link-item/fr-skip-link-item.html.twig',
      'fr-appearance' =>
        'dsfr/component/preferences/appearance/fr-appearance.html.twig',
      'fr-category' => 'dsfr/component/signage/category/fr-category.html.twig',
      'fr-category-link' =>
        'dsfr/component/signage/category/category-link/fr-category-link.html.twig',
      'fr-category-group' =>
        'dsfr/component/signage/category-group/fr-category-group.html.twig',
      'fr-signal' => 'dsfr/component/signage/signal/fr-signal.html.twig',
      'fr-brand' => 'dsfr/core/artwork/brand/fr-brand.html.twig',
      'fr-icon' => 'dsfr/core/artwork/icon/fr-icon.html.twig',
      'fr-illustration' =>
        'dsfr/core/artwork/illustration/fr-illustration.html.twig',
      'fr-pictogram' => 'dsfr/core/artwork/pictogram/fr-pictogram.html.twig',
      'fr-size' => 'dsfr/core/fundamental/size/fr-size.html.twig',
      'fr-display' => 'dsfr/core/text/display/fr-display.html.twig',
      'fr-hint' => 'dsfr/core/text/hint/fr-hint.html.twig',
      'fr-label' => 'dsfr/core/text/label/fr-label.html.twig',
      'fr-legend' => 'dsfr/core/text/legend/fr-legend.html.twig',
      'fr-paragraph' => 'dsfr/core/text/paragraph/fr-paragraph.html.twig',
      'fr-subtitle' => 'dsfr/core/text/subtitle/fr-subtitle.html.twig',
      'fr-title' => 'dsfr/core/text/title/fr-title.html.twig',
      'fr-section' => 'dsfr/utility/colors/section/fr-section.html.twig',
    ];
  }

  public static function getComponentNames(): array
  {
    return [
      'FrButton',
      'FrButtonAppearance',
      'FrButtonClose',
      'FrButtonDropdown',
      'FrButtonLinkExternal',
      'FrButtonLinkInternal',
      'FrButtonLinkStandard',
      'FrButtonTranscription',
      'FrButtonGroup',
      'FrDownload',
      'FrCard',
      'FrCardPartHeaderIcon',
      'FrCardPartHeaderImg',
      'FrCardPartHeaderPictogram',
      'FrCardPartLead',
      'FrCardPartLeadExternal',
      'FrCardPartLeadInternal',
      'FrCardPartMetadata',
      'FrCardPartMetadataGroup',
      'FrCardDownload',
      'FrAccordion',
      'FrAccordionItem',
      'FrDialog',
      'FrDropdown',
      'FrModal',
      'FrAvatar',
      'FrCheckbox',
      'FrCheckboxGroup',
      'FrFeedback',
      'FrFeedbackGroup',
      'FrFieldset',
      'FrInputText',
      'FrRadio',
      'FrRadioGroup',
      'FrSelect',
      'FrTextarea',
      'FrCell',
      'FrContainer',
      'FrFooter',
      'FrFooterPartFat',
      'FrFooterPartFatList',
      'FrFooterPartIdentity',
      'FrFooterPartLegal',
      'FrFooterPartPartners',
      'FrGrid',
      'FrIdentity',
      'FrStack',
      'FrVisual',
      'FrBreadcrumb',
      'FrBreadcrumbItem',
      'FrCardNav',
      'FrLinkExternal',
      'FrLinkInternal',
      'FrLinkStandard',
      'FrLinkGroup',
      'FrSkipLink',
      'FrSkipLinkItem',
      'FrAppearance',
      'FrCategory',
      'FrCategoryLink',
      'FrCategoryGroup',
      'FrSignal',
      'FrBrand',
      'FrIcon',
      'FrIllustration',
      'FrPictogram',
      'FrSize',
      'FrDisplay',
      'FrHint',
      'FrLabel',
      'FrLegend',
      'FrParagraph',
      'FrSubtitle',
      'FrTitle',
      'FrSection',
    ];
  }

  public static function getTemplatePaths(): array
  {
    return [
      'fr-button' => 'dsfr/component/action/button',
      'fr-button-appearance' =>
        'dsfr/component/action/button/button-appearance',
      'fr-button-close' => 'dsfr/component/action/button/button-close',
      'fr-button-dropdown' => 'dsfr/component/action/button/button-dropdown',
      'fr-button-link-external' =>
        'dsfr/component/action/button/button-link-external',
      'fr-button-link-internal' =>
        'dsfr/component/action/button/button-link-internal',
      'fr-button-link-standard' =>
        'dsfr/component/action/button/button-link-standard',
      'fr-button-transcription' =>
        'dsfr/component/action/button/button-transcription',
      'fr-button-group' => 'dsfr/component/action/button-group',
      'fr-download' => 'dsfr/component/action/download',
      'fr-card' => 'dsfr/component/cards/card',
      'fr-card-part-header-icon' =>
        'dsfr/component/cards/card/card-part-header/card-part-header-icon',
      'fr-card-part-header-img' =>
        'dsfr/component/cards/card/card-part-header/card-part-header-img',
      'fr-card-part-header-pictogram' =>
        'dsfr/component/cards/card/card-part-header/card-part-header-pictogram',
      'fr-card-part-lead' => 'dsfr/component/cards/card/card-part-lead',
      'fr-card-part-lead-external' =>
        'dsfr/component/cards/card/card-part-lead/card-part-lead-external',
      'fr-card-part-lead-internal' =>
        'dsfr/component/cards/card/card-part-lead/card-part-lead-internal',
      'fr-card-part-metadata' => 'dsfr/component/cards/card/card-part-metadata',
      'fr-card-part-metadata-group' =>
        'dsfr/component/cards/card/card-part-metadata-group',
      'fr-card-download' => 'dsfr/component/cards/card-download',
      'fr-accordion' => 'dsfr/component/disclosure/accordion',
      'fr-accordion-item' =>
        'dsfr/component/disclosure/accordion/accordion-item',
      'fr-dialog' => 'dsfr/component/disclosure/dialog',
      'fr-dropdown' => 'dsfr/component/disclosure/dropdown',
      'fr-modal' => 'dsfr/component/disclosure/modal',
      'fr-avatar' => 'dsfr/component/editorial/avatar',
      'fr-checkbox' => 'dsfr/component/input/checkbox',
      'fr-checkbox-group' => 'dsfr/component/input/checkbox-group',
      'fr-feedback' => 'dsfr/component/input/feedback',
      'fr-feedback-group' => 'dsfr/component/input/feedback-group',
      'fr-fieldset' => 'dsfr/component/input/fieldset',
      'fr-input-text' => 'dsfr/component/input/input-text',
      'fr-radio' => 'dsfr/component/input/radio',
      'fr-radio-group' => 'dsfr/component/input/radio-group',
      'fr-select' => 'dsfr/component/input/select',
      'fr-textarea' => 'dsfr/component/input/textarea',
      'fr-cell' => 'dsfr/component/layout/cell',
      'fr-container' => 'dsfr/component/layout/container',
      'fr-footer' => 'dsfr/component/layout/footer',
      'fr-footer-part-fat' => 'dsfr/component/layout/footer/footer-part-fat',
      'fr-footer-part-fat-list' =>
        'dsfr/component/layout/footer/footer-part-fat-list',
      'fr-footer-part-identity' =>
        'dsfr/component/layout/footer/footer-part-identity',
      'fr-footer-part-legal' =>
        'dsfr/component/layout/footer/footer-part-legal',
      'fr-footer-part-partners' =>
        'dsfr/component/layout/footer/footer-part-partners',
      'fr-grid' => 'dsfr/component/layout/grid',
      'fr-identity' => 'dsfr/component/layout/identity',
      'fr-stack' => 'dsfr/component/layout/stack',
      'fr-visual' => 'dsfr/component/media/visual',
      'fr-breadcrumb' => 'dsfr/component/navigation/breadcrumb',
      'fr-breadcrumb-item' => 'dsfr/component/navigation/breadcrumb-item',
      'fr-card-nav' => 'dsfr/component/navigation/card-nav',
      'fr-link-external' => 'dsfr/component/navigation/link/link-external',
      'fr-link-internal' => 'dsfr/component/navigation/link/link-internal',
      'fr-link-standard' => 'dsfr/component/navigation/link/link-standard',
      'fr-link-group' => 'dsfr/component/navigation/link-group',
      'fr-skip-link' => 'dsfr/component/navigation/skip-link',
      'fr-skip-link-item' =>
        'dsfr/component/navigation/skip-link/skip-link-item',
      'fr-appearance' => 'dsfr/component/preferences/appearance',
      'fr-category' => 'dsfr/component/signage/category',
      'fr-category-link' => 'dsfr/component/signage/category/category-link',
      'fr-category-group' => 'dsfr/component/signage/category-group',
      'fr-signal' => 'dsfr/component/signage/signal',
      'fr-brand' => 'dsfr/core/artwork/brand',
      'fr-icon' => 'dsfr/core/artwork/icon',
      'fr-illustration' => 'dsfr/core/artwork/illustration',
      'fr-pictogram' => 'dsfr/core/artwork/pictogram',
      'fr-size' => 'dsfr/core/fundamental/size',
      'fr-display' => 'dsfr/core/text/display',
      'fr-hint' => 'dsfr/core/text/hint',
      'fr-label' => 'dsfr/core/text/label',
      'fr-legend' => 'dsfr/core/text/legend',
      'fr-paragraph' => 'dsfr/core/text/paragraph',
      'fr-subtitle' => 'dsfr/core/text/subtitle',
      'fr-title' => 'dsfr/core/text/title',
      'fr-section' => 'dsfr/utility/colors/section',
    ];
  }

  public static function getConstants(): array
  {
    return [
      'button-icon-place' =>
        'Dsfr\\Component\\Action\\Button\\Constant\\ButtonIconPlace',
      'button-variant' =>
        'Dsfr\\Component\\Action\\Button\\Constant\\ButtonVariant',
      'button-intent' =>
        'Dsfr\\Component\\Action\\Button\\Constant\\ButtonIntent',
      'button-align' =>
        'Dsfr\\Component\\Action\\ButtonGroup\\Constant\\ButtonAlign',
      'button-axis' =>
        'Dsfr\\Component\\Action\\ButtonGroup\\Constant\\ButtonAxis',
      'download-extension' =>
        'Dsfr\\Component\\Action\\Download\\Constant\\DownloadExtension',
      'card-variant' => 'Dsfr\\Component\\Cards\\Card\\Constant\\CardVariant',
      'card-part-header-icon-size' =>
        'Dsfr\\Component\\Cards\\Card\\CardPartHeader\\CardPartHeaderIcon\\Constant\\CardPartHeaderIconSize',
      'card-title-element' =>
        'Dsfr\\Component\\Cards\\Card\\CardPartLead\\Constant\\CardTitleElement',
      'accordion-level' =>
        'Dsfr\\Component\\Disclosure\\Accordion\\Constant\\AccordionLevel',
      'accordion-element' =>
        'Dsfr\\Component\\Disclosure\\Accordion\\AccordionItem\\Constant\\AccordionElement',
      'dropdown-button-icon-place' =>
        'Dsfr\\Component\\Disclosure\\Dropdown\\Constant\\DropdownButtonIconPlace',
      'dropdown-button-variant' =>
        'Dsfr\\Component\\Disclosure\\Dropdown\\Constant\\DropdownButtonVariant',
      'modal-placement' =>
        'Dsfr\\Component\\Disclosure\\Modal\\Constant\\ModalPlacement',
      'container-extent' =>
        'Dsfr\\Component\\Layout\\Container\\Constant\\ContainerExtent',
      'footer-part-fat-list-title-element' =>
        'Dsfr\\Component\\Layout\\Footer\\FooterPartFatList\\Constant\\FooterPartFatListTitleElement',
      'grid-breadth' => 'Dsfr\\Component\\Layout\\Grid\\Constant\\GridBreadth',
      'identity-part' =>
        'Dsfr\\Component\\Layout\\Identity\\Constant\\IdentityPart',
      'stack-variant' =>
        'Dsfr\\Component\\Layout\\Stack\\Constant\\StackVariant',
      'link-icon-place' =>
        'Dsfr\\Component\\Navigation\\Link\\Constant\\LinkIconPlace',
      'link-align' =>
        'Dsfr\\Component\\Navigation\\LinkGroup\\Constant\\LinkAlign',
      'link-axis' =>
        'Dsfr\\Component\\Navigation\\LinkGroup\\Constant\\LinkAxis',
      'category-icon-place' =>
        'Dsfr\\Component\\Signage\\Category\\Constant\\CategoryIconPlace',
      'signal-title-element' =>
        'Dsfr\\Component\\Signage\\Signal\\Constant\\SignalTitleElement',
      'brand-livery' => 'Dsfr\\Core\\Artwork\\Brand\\Constant\\BrandLivery',
      'issuer' => 'Dsfr\\Core\\Artwork\\Brand\\Constant\\Issuer',
      'icon-name' => 'Dsfr\\Core\\Artwork\\Icon\\Constant\\IconName',
      'icon-place' => 'Dsfr\\Core\\Artwork\\Icon\\Constant\\IconPlace',
      'icon-style-size' => 'Dsfr\\Core\\Artwork\\Icon\\Constant\\IconStyleSize',
      'pictogram-name' =>
        'Dsfr\\Core\\Artwork\\Pictogram\\Constant\\PictogramName',
      'aspect-ratio' =>
        'Dsfr\\Core\\Fundamental\\AspectRatio\\Constant\\AspectRatio',
      'fit-ratio' => 'Dsfr\\Core\\Fundamental\\AspectRatio\\Constant\\FitRatio',
      'color-emphasis' =>
        'Dsfr\\Core\\Fundamental\\Color\\Constant\\ColorEmphasis',
      'color-family' => 'Dsfr\\Core\\Fundamental\\Color\\Constant\\ColorFamily',
      'color-intent' => 'Dsfr\\Core\\Fundamental\\Color\\Constant\\ColorIntent',
      'color-emphasis-context' =>
        'Dsfr\\Core\\Fundamental\\Color\\Constant\\ColorEmphasisContext',
      'color-emphasis-story' =>
        'Dsfr\\Core\\Fundamental\\Color\\Constant\\ColorEmphasisStory',
      'color-intent-system' =>
        'Dsfr\\Core\\Fundamental\\Color\\Constant\\ColorIntentSystem',
      'axis' => 'Dsfr\\Core\\Fundamental\\Placement\\Constant\\Axis',
      'align' => 'Dsfr\\Core\\Fundamental\\Placement\\Constant\\Align',
      'place' => 'Dsfr\\Core\\Fundamental\\Placement\\Constant\\Place',
      'size' => 'Dsfr\\Core\\Fundamental\\Size\\Constant\\Size',
      'gap' => 'Dsfr\\Core\\Fundamental\\Space\\Constant\\Gap',
      'font-weight' =>
        'Dsfr\\Core\\Fundamental\\Typography\\Constant\\FontWeight',
      'line-height' =>
        'Dsfr\\Core\\Fundamental\\Typography\\Constant\\LineHeight',
      'button-type' => 'Dsfr\\Core\\Native\\NativeButton\\Constant\\ButtonType',
      'native-dialog-closedby' =>
        'Dsfr\\Core\\Native\\NativeDialog\\Constant\\NativeDialogClosedby',
      'heading-element' =>
        'Dsfr\\Core\\Native\\NativeHeading\\Constant\\HeadingElement',
      'input-text-type' =>
        'Dsfr\\Core\\Native\\NativeInputText\\Constant\\InputTextType',
      'textarea-resize' =>
        'Dsfr\\Core\\Native\\NativeTextarea\\Constant\\TextareaResize',
      'text-style' => 'Dsfr\\Core\\Text\\Constant\\TextStyle',
      'display-level' => 'Dsfr\\Core\\Text\\Display\\Constant\\DisplayLevel',
      'display-element' =>
        'Dsfr\\Core\\Text\\Display\\Constant\\DisplayElement',
      'legend-level' => 'Dsfr\\Core\\Text\\Legend\\Constant\\LegendLevel',
      'legend-element' => 'Dsfr\\Core\\Text\\Legend\\Constant\\LegendElement',
      'paragraph-level' =>
        'Dsfr\\Core\\Text\\Paragraph\\Constant\\ParagraphLevel',
      'subtitle-level' => 'Dsfr\\Core\\Text\\Subtitle\\Constant\\SubtitleLevel',
      'subtitle-element' =>
        'Dsfr\\Core\\Text\\Subtitle\\Constant\\SubtitleElement',
      'title-level' => 'Dsfr\\Core\\Text\\Title\\Constant\\TitleLevel',
    ];
  }
}
