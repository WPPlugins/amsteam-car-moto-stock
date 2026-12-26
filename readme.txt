=== AMSteam Car & Moto Stock ===
Contributors: amsteam
Tags: vehicles, dealership, automotive, classifieds, sellers
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Automotive marketplace and vehicle directory plugin with maps, Gutenberg blocks, WPML, and built-in or WooCommerce payments.

== Description ==

AMSteam Car & Moto Stock provides everything needed to build a complete automotive directory or vehicle marketplace. It includes ready-made templates, customizable settings, user management, payment integrations, and tools for both dealers and private sellers.

= Features =

* Pre-built pages: search, vehicle listing, dealer profile, payments, and user dashboard.
* Submit and manage vehicle listings from both the admin panel and the front-end.
* Custom fields for vehicle specifications.
* Easy setup wizard and modular configuration.
* Advanced and flexible search system with 4-level cascading location filters.
* Favorite vehicles, saved searches with automated email alerts, and vehicle comparison.
* Print-ready vehicle listing sheets and built-in vector QR codes.
* Membership packages, subscriptions, and pay-per-listing monetization.
* Built-in payment methods (Free activation, Bank / Wire Transfer, PayPal, Stripe) plus optional WooCommerce Checkout integration.
* Invoices and transaction logs.
* Featured and related listings.
* Interactive maps (Google Maps and OpenStreetMap), address autocomplete, geolocation radius search, and directions.
* Google reCAPTCHA v3 and Cloudflare Turnstile spam protection, plus social sharing.
* Contact dealer or manager forms and test-drive / viewing scheduling.
* Built-in auto loan payment calculator (single vehicle page and sidebar widget).
* Classic WordPress widgets (Search Sidebar, Account & Quota, Cars List, Taxonomy Browser, Loan Calculator, Top Managers) and Gutenberg block support.
* Fully responsive templates that can be overridden in your theme.
* Compatible with WPML.

== External Services ==

This plugin connects to external services when the corresponding features are enabled by the site administrator. Only the data required for these services to function is transmitted.

= Google Maps Platform (Maps JavaScript API, Places API, Geocoding API) =
* **Purpose:** Displays interactive maps, location markers, driving routes, and address autocomplete on search pages, submission forms, and vehicle listings.
* **Data transmitted:** User geolocation (if consented) or default map coordinates, address search queries, IP address, and browser headers when a map is loaded.
* **Service provider:** Google LLC
* **Terms of Service:** https://www.google.com/help/terms_maps/
                        https://cloud.google.com/maps-platform/terms
* **Privacy Policy:** https://policies.google.com/privacy

= OpenStreetMap & Nominatim =
* **Purpose:** Free alternative map tile provider and address geocoding service (requires no API key).
* **Data transmitted:** Map viewport coordinates, zoom level, address search queries, IP address, and browser headers when OpenStreetMap is active.
* **Service provider:** OpenStreetMap Foundation
* **Terms of Service:** https://osmfoundation.org/wiki/Terms_of_Use (Nominatim Usage Policy: https://operations.osmfoundation.org/policies/nominatim/)
* **Privacy Policy:** https://osmfoundation.org/wiki/Privacy_Policy

= Social Sharing Links (Facebook, X/Twitter, LinkedIn, Tumblr, Pinterest, WhatsApp) =
* **Purpose:** Allows visitors to share vehicle listings on social networks.
* **Data transmitted:** Listing URL and title are passed as URL query parameters only when a user explicitly clicks a share button.
* **Terms of Service:**
    * Facebook / Meta: https://www.facebook.com/terms/
    * WhatsApp: https://www.whatsapp.com/legal/terms-of-service
    * X (Twitter): https://x.com/tos
    * LinkedIn: https://www.linkedin.com/legal/user-agreement
    * Tumblr: https://www.tumblr.com/policy
    * Pinterest: https://policy.pinterest.com/en/terms-of-service
* **Policies:**
  * Facebook / Meta : https://www.facebook.com/privacy/policy/
  * WhatsApp : https://www.whatsapp.com/legal/privacy-policy
  * X (Twitter): https://privacy.x.com/
  * LinkedIn: https://www.linkedin.com/legal/privacy-policy
  * Tumblr: https://www.tumblr.com/privacy/en
  * Pinterest: https://policy.pinterest.com/en/privacy-policy

= PayPal REST API =
  * **Purpose:** Processes online payments, orders, and transactions securely on the website.
  * **Data transmitted:** Order details (amount, currency, item description), payer information, and payment authorization tokens are transmitted via encrypted API requests when a user initiates a payment.
  * **Service provider:** PayPal, Inc.
  * **Terms of Service:**
    * https://www.paypal.com/us/legalhub/paypal/useragreement-full
  * **Policies:**
    * Privacy Statement: https://www.paypal.com/us/legalhub/paypal/privacy-full
    * Developer Agreement: https://www.paypal.com/us/legalhub/paypal/xdeveloper-full
    * API Policies & Guidelines: https://developer.paypal.com/api/rest/reference/policies-and-guidelines
    * All User Agreements: https://www.paypal.com/us/legalhub/paypal/home

= Stripe Checkout API =
* **Purpose:** Processes credit and debit card payments for packages and single listings via Stripe Hosted Checkout Sessions.
* **Data transmitted:** Payment amount, currency, invoice reference ID, and item title when a checkout session is created. Card details are entered exclusively on Stripe's hosted payment page; the plugin never stores or handles card data.
* **Service provider:** Stripe, Inc.
* **Policies & Terms:**
    * Privacy Policy: https://stripe.com/privacy
    * Privacy Center: https://stripe.com/legal/privacy-center
    * Services Agreement (Merchant Terms): https://stripe.com/legal/ssa
    * Consumer Terms of Service: https://stripe.com/legal/consumer
    * Legal Hub: https://stripe.com/legal

= Google reCAPTCHA (v3) =
* **Purpose:** Protects registration, login, password reset, listing submission, saved search, and contact forms against spam and automated abuse.
* **Data transmitted:** reCAPTCHA verification token, visitor IP address, cookies, and browser interaction metrics upon form submission.
* **Service provider:** Google LLC
* **Terms of Service:** https://policies.google.com/terms
* **Privacy Policy:** https://policies.google.com/privacy
* **reCAPTCHA APIs Terms of Service:** https://developers.google.com/terms

= Cloudflare Turnstile =
* **Purpose:** Protects registration, login, password reset, listing submission, saved search, and contact forms against spam and automated abuse.
* **Data transmitted:** Turnstile verification token, visitor IP address, and browser interaction signals upon form verification.
* **Service provider:** Cloudflare, Inc.
* **Policies & Terms:**
    * Turnstile Privacy Addendum: https://www.cloudflare.com/turnstile-privacy-policy/
    * General Privacy Policy: https://www.cloudflare.com/privacypolicy/
    * Website & Online Services Terms: https://www.cloudflare.com/website-terms/

== Installation ==

1. Upload the `amsteam-car-moto-stock` folder to the `/wp-content/plugins/` directory or install the ZIP archive via **Plugins -> Add New -> Upload Plugin**.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. Go to **AMSteam Car & Moto Stock -> Setup Page** to automatically create the required front-end pages.
4. Go to **AMSteam Car & Moto Stock -> Options** to configure currencies, maps, and payment gateways.

== Frequently Asked Questions ==

= Can I customize the vehicle templates? =

Yes. Copy any template file from `wp-content/plugins/amsteam-car-moto-stock/templates/` into `wp-content/themes/your-theme/amsteam-car-moto-stock/` to safely customize the layout without losing changes during plugin updates.

= Can I use interactive maps without a Google Maps API key? =

Yes. Interactive maps are disabled by default to protect visitor privacy. You can enable **OpenStreetMap** in **AMSteam Car & Moto Stock -> Options -> Maps** to display maps, markers, and address geocoding completely free without requiring an API key.

= What monetization modes are supported? =

AMSteam Car & Moto Stock supports three submission modes: **Free Submission**, **Pay Per Listing** (with optional paid Featured upgrades), and **Membership Packages** (with configurable listing limits, Featured slots, and expiration periods). Payments can be processed using the built-in gateways (PayPal, Stripe, Bank Transfer) or delegated directly to **WooCommerce Checkout** when WooCommerce is active.

== Screenshots ==

1. AMSteam Car & Moto Stock Options panel
2. Adding a new vehicle in the admin panel
3. Dealer and manager management
4. Listing approval screen
5. Example invoice after payment
6. Adding a vehicle from the front-end
7. User dashboard features
8. Supported payment methods
9. User profile page
10. Vehicle listing layout on the front-end

== Third Party Libraries ==

* **Select2 (v4.1.0)**
  * Source: https://github.com/select2/select2
  * License: MIT License — https://github.com/select2/select2/blob/develop/LICENSE.md
* **Swiper (v14.5.0)**
  * Source: https://github.com/nolimits4web/swiper
  * License: MIT License — https://github.com/nolimits4web/swiper/blob/master/LICENSE
* **GLightbox (v3.3.1)**
  * Source: https://github.com/biati-digital/glightbox
  * License: MIT License — https://github.com/biati-digital/glightbox/blob/master/LICENSE.md
* **Leaflet (v1.9.4)**
  * Source: https://github.com/leaflet/Leaflet
  * License: BSD-2-Clause License — https://github.com/Leaflet/Leaflet/blob/main/LICENSE
* **jQuery UI Touch Punch**
  * Uses the version bundled with WordPress core (`jquery-touch-punch`).

== Changelog ==

= 1.0.0 =
* Initial Release.

== Upgrade Notice ==

= 1.0.0 =
Initial release of AMSteam Car & Moto Stock.
