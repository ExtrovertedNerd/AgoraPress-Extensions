# Product Catalog: Bazaar

A storefront theme for shops selling digital goods, merch, and physical items. The home stall is a product grid with category filters, a product detail layout, and a header ready for cart and checkout.

**Theme Name:** Product Catalog: Bazaar

The directory is `Product-catalog-bazaar`. AgoraPress only registers a theme when the folder slug is already lowercase, so this package also includes the symlink `product-catalog-bazaar` → `Product-catalog-bazaar`. Release zips that copy directories without following links will not list the theme until that symlink is preserved.

There is no core cart. A good is a published post. Price, kind, image, and category are post meta: `bazaar_price`, `bazaar_kind` (`digital`, `merch`, or `physical`), `bazaar_image` (an http or root-relative URL), and `bazaar_category` (a slug). Cart and Checkout in the header are links to `/cart/` and `/checkout/`. Add to cart on a product is a GET link. Nothing here writes an order.

## Appearance

The site default is the option `product_catalog_bazaar_color_mode` (`system`, `light`, or `dark`). A visitor’s choice stays in `localStorage` under `product-catalog-bazaar-color-mode` and wins over the site default. Auto follows `prefers-color-scheme`. The header button cycles Auto, Light, and Dark.

## Catalog

Filters:

- `product_catalog_bazaar_intro`
- `product_catalog_bazaar_goods`
- `product_catalog_bazaar_categories`
- `product_catalog_bazaar_forum_index_data`
- `product_catalog_bazaar_forum_topics_data`
- `product_catalog_bazaar_topic_posts_data`

Category chips are GET links (`bazaar_cat`). When a post has no `bazaar_category`, the chip row falls back to Digital, Merch, and Physical. Real terms are read only when `AP_Taxonomy` is loaded.
