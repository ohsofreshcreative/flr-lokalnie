<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class Product extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        'woocommerce.single-product',
    ];

    /**
     * Dane strony wydarzenia (produkt WooCommerce + pola ACF z app/Woo/ProductFields.php).
     */
    public function with(): array
    {
        $id = get_the_ID();
        $product = function_exists('wc_get_product') ? wc_get_product($id) : null;

        $date_raw = get_field('event_date', $id);
        $program = get_field('programis', $id);
        $program_url = is_array($program) ? ($program['url'] ?? '') : (string) $program;

        $open = (bool) get_field('is_registration_open', $id)
            && $product
            && $product->is_purchasable()
            && $product->is_in_stock();

        return [
            'event' => [
                'title' => $product ? $product->get_name() : get_the_title(),
                'subtitle' => get_field('subtitle', $id),
                'image_id' => get_post_thumbnail_id($id),
                'certificate' => [
                    'img' => get_field('cert-img', $id),
                    'link' => get_field('cert-link', $id),
                ],
                'place_name' => get_field('miejsce', $id),
                'place_address' => get_field('city', $id),
                'date' => $date_raw ? date_i18n('j F Y', strtotime($date_raw)) : '',
                'time' => get_field('event_time', $id),
                'short_description' => $product ? wc_format_content($product->get_short_description()) : '',
                'description' => $product ? wc_format_content($product->get_description()) : '',
                'includes_header' => get_field('includes_header', $id),
                'includes' => array_values(array_filter(
                    get_field('includes', $id) ?: [],
                    fn ($row) => ! empty($row['text'])
                )),
                'price' => $product && $product->get_price() !== '' ? wc_price(wc_get_price_to_display($product)) : '',
                'open' => $open,
                'status' => $open ? '' : get_field('registration_closed_text', $id),
                'cart_url' => $product ? $product->add_to_cart_url() : '',
                'program_url' => $program_url,
            ],
            'partners' => $this->partners($id),
        ];
    }

    /**
     * Grupy logotypów: stali organizatorzy + logo partnera, patroni honorowi.
     */
    protected function partners(int $id): array
    {
        $organizers = [
            ['url' => '/wp-content/uploads/2025/12/snlr_color.png', 'alt' => 'SNLR'],
            ['url' => '/wp-content/uploads/2025/12/eve.svg', 'alt' => 'EVE'],
        ];

        if ($partner = get_field('partner', $id)) {
            $organizers[] = ['url' => $partner, 'alt' => 'Partner'];
        }

        $patrons = array_values(array_filter(array_map(
            fn ($row) => ! empty($row['honorary_patron_logo'])
                ? ['url' => $row['honorary_patron_logo'], 'alt' => 'Logo patrona honorowego']
                : null,
            get_field('honorary_patrons', $id) ?: []
        )));

        return array_values(array_filter([
            ['title' => 'Organizatorzy', 'logos' => $organizers],
            ['title' => 'Patroni honorowi', 'logos' => $patrons],
        ], fn ($group) => ! empty($group['logos'])));
    }
}
