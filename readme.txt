=== Zake GPSR Product Safety – Lite ===
Contributors: kingstep
Tags: woocommerce, gpsr, product safety, manufacturer, responsible person
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Requires Plugins: woocommerce
Stable tag: 1.0.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Display manufacturer, EU responsible person and safety warnings on WooCommerce product pages using per-product information.

== Description ==

GPSR Product Safety Lite helps you display product safety information on your WooCommerce product pages.

Enter the following information in each product's GPSR (EU Safety) tab:

* Manufacturer name, postal address and email or website.
* EU responsible person name, postal address and email or website.
* Safety warnings, one per line.

The information appears automatically after the main product summary. Lite uses only the information entered on the individual product. There is no licence key, commercial licence-server request or private updater in the free edition.

The plugin does not verify the accuracy or completeness of the information entered. Displaying this information alone does not establish legal compliance with the EU General Product Safety Regulation.

= GPSR Pro =

The separately distributed Pro edition adds:

* Shop-wide manufacturer and EU responsible person defaults.
* Global safety warnings and per-product overrides.
* Custom block title and display position, including product tabs.
* The [gpsr_info] shortcode for custom placement.
* Additional product structured data.

[Discover GPSR Pro](https://www.zake.pro/gpsr-woocommerce/)

= Switching editions without losing settings =

Lite and Pro share the seven product information fields. Lite does not modify Pro global settings, licence data or the per-product choice to use shop defaults. It does not delete these values when deactivated or removed.

When switching from Pro to Lite, global defaults, custom display settings, Pro shortcodes and additional structured data are not applied. Products that rely only on global defaults need individually entered details to show safety information in Lite. Reactivating Pro restores its own settings and behavior.

If both editions are active, Lite yields to Pro and does not register its product fields or frontend output. Do not keep multiple renamed copies of either edition installed.

== Installation ==

1. Install and activate WooCommerce.
2. Upload the zake-gpsr-product-safety-lite folder to wp-content/plugins/ or install the ZIP through Plugins > Add New.
3. Activate Zake GPSR Product Safety – Lite.
4. Edit a product, open the GPSR (EU Safety) tab and enter its details.
5. Save or update the product. Information is displayed on published product pages.

== Frequently Asked Questions ==

= Does Lite use my Pro shop defaults? =

No. Lite uses only the seven per-product information fields. Existing Pro defaults and display settings remain stored and are available when Pro is reactivated.

= Is a licence or external account required? =

No. Lite does not include commercial licence activation or a private updater. It does not send the entered product details to an external service.

= What happens to my data when I remove Lite? =

Lite leaves the shared product fields and Pro settings intact. Clear product fields manually if you no longer want them stored.

= Does it provide a legal compliance guarantee? =

No. You are responsible for supplying accurate, complete and applicable information. Seek professional advice about the obligations applying to your products.

= Does Lite add structured data or a shortcode? =

No. Additional structured data and the [gpsr_info] shortcode belong to the Pro edition. Lite displays an automatic block at a fixed position.

== Changelog ==

= 1.0.3 =
* Editions no longer deactivate each other outside the activation action you initiated; the Lite edition yields to Pro when both are active.
* Corrected precedence so a site-active Pro edition always wins over Lite, including when Lite is network-active.

= 1.0.2 =
* Added French, German, Spanish and Italian translations.
* Fixed translation loading so the interface actually uses the site language.

= 1.0.1 =
* Preserve shared data and Pro settings during reversible edition switches.
* Automatically deactivate the previous edition after activation.

= 1.0.0 =
* Initial free edition with per-product manufacturer, EU responsible person and safety warnings.
* Automatic display on published WooCommerce products.
* Preserves Pro settings and shared product data across edition switches.
