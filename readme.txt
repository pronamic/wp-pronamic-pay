=== Pronamic Pay ===
Contributors: pronamic, remcotolsma
Tags: pronamic, pay, ideal, payment, gateway
Donate link: https://www.pronamic.eu/donate/?for=wp-plugin-pronamic-pay&source=wp-plugin-readme-txt
Requires at least: 6.8
Tested up to: 7.2
Requires PHP: 8.3
Stable tag: 11.10.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

The Pronamic Pay plugin adds payment methods like iDEAL | Wero, Bancontact, credit card and more to your WordPress site for a variety of payment providers.

== Description ==

[Pronamic Pay](https://www.pronamicpay.com/) · [Pronamic](https://www.pronamic.eu/) · [GitHub](https://github.com/pronamic/wp-pronamic-pay)

Pronamic Pay is the best plugin available to accept payments on your site with support for payment methods like iDEAL | Wero (Netherlands), Bancontact (Belgium), Sofort (Europe) and credit card, among others. Easily add the configuration details of your payment service provider account and enable the payment method in one of the supported e-commerce plugins. With over 200,000 downloads, the plugin has proven itself as a reliable WordPress solution to use for your payments.

### Key Benefits

*   Supports a wide variety of payment providers.
*   Seamless integration with popular e-commerce and form builder plugins.
*   Automatically updates payment status of orders in WordPress.
*   Easily manage (multiple) payment provider configurations.
*   Continually updated to support the latest e-commerce plugins.
*   Built-in generation of required security certificates.
*   Works with all popular WordPress e-commerce plugins.
*   Recurring payments support for Mollie.
*   Reliable payment solution, with over 200,000 downloads.

### Supported WordPress e-commerce plugins

*	[Charitable](https://www.wpcharitable.com/)
*	[Contact Form 7](https://contactform7.com/) (requires [Premium](https://www.pronamicpay.com/))
*	[Easy Digital Downloads](https://easydigitaldownloads.com/)
*	[Event Espresso 4](https://eventespresso.com/)
*	[Event Espresso 4 Decaf](https://eventespresso.com/)
*	[Formidable Forms](https://formidableforms.com/)
*	[Give](https://givewp.com/)
*	[Gravity Forms](https://www.gravityforms.com/)
*	[MemberPress](https://www.memberpress.com/)
*	[Ninja Forms](https://ninjaforms.com/)
*	[Restrict Content Pro](https://restrictcontentpro.com/)
*	[WooCommerce](https://woocommerce.com/)

### Supported payment providers

*	ABN AMRO – iDEAL Zelfbouw – iDEAL 2.0
*	Adyen (requires [Add-On](https://www.pronamicpay.com/))
*	Buckaroo - HTML
*	EMS - e-Commerce
*	ING – iDEAL Advanced - iDEAL 2.0
*	Mollie
*	MultiSafepay - Connect
*	Pay.nl
*	Rabobank - Rabo Smart Pay
*	Rabobank - Rabo iDEAL Professional - iDEAL 2.0

== Installation ==

### Requirements

The Pronamic Pay plugin extends WordPress extensions with payment methods such as iDEAL, Bancontact, Sofort and credit cards. To offer the payment methods to the visitors of your WordPress website you also require one of these e-commerce or form builder extensions.

### Automatic installation

Automatic installation is the easiest option as WordPress handles the file transfers itself and you don’t need to leave your web browser. To do an automatic install of Pronamic Pay, log in to your WordPress dashboard, navigate to the Plugins menu and click Add New.

In the search field type “Pronamic Pay” and click Search Plugins. Once you’ve found the plugin you can view details about it such as the the point release, rating and description. Most importantly of course, you can install it by simply clicking “Install Now”.

### Manual installation

The manual installation method involves downloading the plugin and uploading it to your webserver via your favourite FTP application. The WordPress codex contains [instructions on how to do this](http://codex.wordpress.org/Managing_Plugins#Manual_Plugin_Installation).

### Updating

Automatic updates should work like a charm; as always though, ensure you backup your site just in case.

== Screenshots ==

1. Payments overview with status, payment method and customer.
2. Payment details with customer, lines and gateway data.
3. Subscriptions overview with recurrence and next payment.
4. Subscription details with phases and payments.
5. Payment gateway configurations for multiple providers.
6. Mollie configuration with API key.
7. Payment methods of the Mollie configuration.
8. Reports with the payments of this year.
9. Payment form in the block editor.
10. Payment form on the frontend of a website.
11. WooCommerce checkout with payment methods.
12. Gravity Forms payment feed.
13. Gravity Forms form with payment method field.

== Changelog ==

<!-- Start changelog -->

### [11.10.1] - 2026-12-29

#### Security

- EMS e-Commerce, Rabo Smart Pay and Adyen: the payment return and webhook handlers now verify that a request belongs to the payment before redirecting the visitor, so the WooCommerce order received URL is no longer exposed to unrelated requests.

#### Composer

- Changed `wp-pay-gateways/ems-e-commerce` from `v4.4.3` to `v4.4.4`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-ems-e-commerce/releases/tag/v4.4.4
- Changed `wp-pay-gateways/omnikassa-2` from `v5.0.2` to `v5.0.3`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-rabo-smart-pay/releases/tag/v5.0.3
- Changed `wp-pay-gateways/adyen` from `v5.1.0` to `v5.1.2`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-adyen/releases/tag/v5.1.2

Full Changelog: [`v11.10.0...v11.10.1`][11.10.1]

[11.10.1]: https://github.com/pronamic/wp-pronamic-pay/compare/v11.10.0...v11.10.1

### [11.10.0] - 2026-12-28

#### Changed

- **Gravity Forms:** the icon display modes of the payment method and issuer fields now use the Gravity Forms choice markup and a stylesheet. Custom CSS for `.gfield_radio li` may need to be adjusted. Please check your forms after updating.
- Gravity Forms: the first payment method is now selected by default in the icon display modes, unless the field has a placeholder.

#### Fixed

- Gravity Forms: payments are now started for submissions through `admin-ajax.php` and `admin-post.php`. ([pronamic/wp-pronamic-pay-gravityforms#80](https://github.com/pronamic/wp-pronamic-pay-gravityforms/issues/80))
- Gravity Forms: fixed the layout, keyboard accessibility and selected state of the icon display modes of the payment method and issuer fields. ([pronamic/wp-pronamic-pay-gravityforms#77](https://github.com/pronamic/wp-pronamic-pay-gravityforms/issues/77))
- Mollie: a failure to link a Mollie customer to a WordPress user no longer aborts the start or status update of a payment. The failure is now added as a payment note. ([pronamic/wp-pronamic-pay-mollie#117](https://github.com/pronamic/wp-pronamic-pay-mollie/issues/117))
- Gravity Forms and Mollie: fixed translations being loaded too early. ([pronamic/wp-pronamic-pay-gravityforms#76](https://github.com/pronamic/wp-pronamic-pay-gravityforms/issues/76))

#### Composer

- Changed `wp-pay-extensions/gravityforms` from `v4.14.0` to `v4.15.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-gravityforms/releases/tag/v4.15.0
- Changed `wp-pay-gateways/mollie` from `v4.22.0` to `v4.22.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-mollie/releases/tag/v4.22.1

Full Changelog: [`v11.9.0...v11.10.0`][11.10.0]

[11.10.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v11.9.0...v11.10.0

### [11.9.0] - 2026-12-28

#### Changed

- **Contact Form 7:** choices without an amount in a `pronamic_pay_amount` field, such as "No donation", now need a pipe: `"No donation|0"`. Without it the visitor sees a validation error. Please check your forms before updating.

#### Fixed

- Pronamic Forms, including the donation form: amounts entered with a decimal comma or thousands separators, such as `25,00` and `1.250,00`, no longer result in an error when submitting a form.
- Contact Form 7: text after an amount no longer changes the amount. On sites with a decimal point, `25,00 €` was charged as 2500 instead of 25.
- Contact Form 7: invalid amounts now show a validation error in all field types. Previously the form was sent without a payment, or with a total that was too low.
- Contact Form 7: the amount of checkboxes hidden by the "Conditional Fields for Contact Form 7" plugin is now ignored.

#### Composer

- Changed `wp-pay-extensions/contact-form-7` from `v4.2.3` to `v4.3.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-contact-form-7/releases/tag/v4.3.0
- Changed `pronamic/wp-money` from `2.5.0` to `2.6.0`.
	Release notes: https://github.com/pronamic/wp-money/releases/tag/v2.6.0
- Changed `pronamic/wp-pay-logos` from `v2.3.4` to `v2.3.5`.
	Release notes: https://github.com/pronamic/wp-pay-logos/releases/tag/v2.3.5
- Changed `pronamic/wp-pronamic-forms` from `v2.1.2` to `v2.1.4`.
	Release notes: https://github.com/pronamic/pronamic-forms/releases/tag/v2.1.4

Full Changelog: [`v11.8.2...v11.9.0`][11.9.0]

[11.9.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v11.8.2...v11.9.0

### [11.8.2] - 2026-12-23

#### Fixed

- WooCommerce Subscriptions: renewal orders are now set to failed when the payment is fully charged back, so the subscription is put on hold and the customer receives an email with a payment link. Other chargebacks of renewal orders are recorded in an order note. ([pronamic/pronamic.shop#71](https://github.com/pronamic/pronamic.shop/issues/71))

#### Composer

- Changed `wp-pay-extensions/woocommerce` from `v4.17.0` to `v4.17.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-woocommerce/releases/tag/v4.17.1

Full Changelog: [`v11.8.1...v11.8.2`][11.8.2]

[11.8.2]: https://github.com/pronamic/wp-pronamic-pay/compare/v11.8.1...v11.8.2

### [11.8.1] - 2026-12-23

#### Changed

- Updated the PayPal and Triodos Bank logos to their new branding.
- The plugin package is considerably smaller, because the Triodos Bank card background no longer contains a 2.2 MB image.

#### Composer

- Changed `wp-pay/core` from `v4.37.0` to `v4.37.1`.
	Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.37.1
- Changed `pronamic/wp-pay-logos` from `v2.3.2` to `v2.3.4`.
	Release notes: https://github.com/pronamic/wp-pay-logos/releases/tag/v2.3.4

Full Changelog: [`v11.8.0...v11.8.1`][11.8.1]

[11.8.1]: https://github.com/pronamic/wp-pronamic-pay/compare/v11.8.0...v11.8.1

### [11.8.0] - 2026-12-16

#### Changed

- The version number now matches Pronamic Pay Premium 11.8.0. No other changes compared to 11.7.1.

Full Changelog: [`v11.7.1...v11.8.0`][11.8.0]

[11.8.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v11.7.1...v11.8.0

### [11.7.1] - 2026-12-16

#### Changed

- Ninja Forms: without a currency setting, the currency now falls back to `USD`, the Ninja Forms default.

#### Fixed

- Ninja Forms: the "Payment Methods" field now falls back to the payment methods of the default gateway configuration if the form has no "Collect Payment" action (yet), instead of having no options. ([pronamic/pronamic-pay-with-mollie-for-ninja-forms#3](https://github.com/pronamic/pronamic-pay-with-mollie-for-ninja-forms/issues/3))
- Ninja Forms: the options of the issuer field are now registered as a filter, because Ninja Forms applies `ninja_forms_render_options_{$type}` as a filter.

#### Composer

- Changed `wp-pay-extensions/ninjaforms` from `v3.3.5` to `v3.4.0`.
  - Fixed the "Payment Methods" field without a "Collect Payment" action and changed the currency fallback to `USD`.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-ninjaforms/releases/tag/v3.3.6
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-ninjaforms/releases/tag/v3.4.0

Full Changelog: [`v11.7.0...v11.7.1`][11.7.1]

[11.7.1]: https://github.com/pronamic/wp-pronamic-pay/compare/v11.7.0...v11.7.1

### [11.7.0] - 2026-12-04

#### Added

- MemberPress: added pausing and resuming subscriptions for members, when MemberPress allows it. ([pronamic/wp-pronamic-pay-memberpress#11](https://github.com/pronamic/wp-pronamic-pay-memberpress/issues/11))
- MemberPress: added the admin email for a new subscription, as the gateways of MemberPress send it. ([pronamic/wp-pronamic-pay-memberpress#72](https://github.com/pronamic/wp-pronamic-pay-memberpress/issues/72))
- MemberPress: added the currency of the MemberPress transaction and subscription to the Pronamic payment and subscription. ([pronamic/wp-pronamic-pay-memberpress#73](https://github.com/pronamic/wp-pronamic-pay-memberpress/issues/73))
- MemberPress: added the subscription ID to the thank-you page URL, as the checkout of MemberPress does. ([pronamic/wp-pronamic-pay-memberpress#74](https://github.com/pronamic/wp-pronamic-pay-memberpress/issues/74))
- Added the `pronamic_pay_subscription_mandate_payment_methods` filter for the payment methods that can be chosen on the subscription mandate page. ([pronamic/wp-pay-core#274](https://github.com/pronamic/wp-pay-core/pull/274))

#### Changed

- MemberPress: requires MemberPress 1.14.4 or higher. ([pronamic/wp-pronamic-pay-memberpress#100](https://github.com/pronamic/wp-pronamic-pay-memberpress/issues/100))
- MemberPress: the gateways for Bitcoin, Direct Debit via SOFORT, Giropay and SOFORT Banking are marked as deprecated, payment providers no longer offer these payment methods. ([pronamic/wp-pronamic-pay-memberpress#115](https://github.com/pronamic/wp-pronamic-pay-memberpress/issues/115))

#### Fixed

- MemberPress: fixed the upgrade and downgrade logic running for every renewal payment, a renewal payment no longer cancels another subscription of the member in the same group. ([pronamic/wp-pronamic-pay-memberpress#55](https://github.com/pronamic/wp-pronamic-pay-memberpress/issues/55))
- MemberPress: fixed the integration being registered twice when the MemberPress add-on is also active, which sent emails twice. ([pronamic/wp-pronamic-pay-memberpress#57](https://github.com/pronamic/wp-pronamic-pay-memberpress/issues/57))
- MemberPress: fixed the limit of payment cycles of a membership not being applied, and a subscription with a limit of 1 payment cycle being charged twice. ([pronamic/wp-pronamic-pay-memberpress#63](https://github.com/pronamic/wp-pronamic-pay-memberpress/issues/63), [pronamic/wp-pronamic-pay-memberpress#79](https://github.com/pronamic/wp-pronamic-pay-memberpress/issues/79))
- MemberPress: fixed a failed direct debit expiring the transaction of a later renewal that was already paid, which ended the membership. ([pronamic/wp-pronamic-pay-memberpress#25](https://github.com/pronamic/wp-pronamic-pay-memberpress/issues/25))
- MemberPress: fixed pausing, resuming, cancelling or deleting a MemberPress subscription changing the Pronamic Pay subscription of another extension with the same source ID. ([pronamic/wp-pronamic-pay-memberpress#88](https://github.com/pronamic/wp-pronamic-pay-memberpress/issues/88))
- MemberPress: fixed refunds in the MemberPress admin, the refunded transaction email is no longer sent twice and the refund now goes to the paid payment for the amount that is not refunded yet. ([pronamic/wp-pronamic-pay-memberpress#65](https://github.com/pronamic/wp-pronamic-pay-memberpress/issues/65), [pronamic/wp-pronamic-pay-memberpress#114](https://github.com/pronamic/wp-pronamic-pay-memberpress/issues/114), [pronamic/wp-pronamic-pay-memberpress#121](https://github.com/pronamic/wp-pronamic-pay-memberpress/issues/121))
- MemberPress: fixed payment methods without support for recurring payments, such as Klarna, in3 or bank transfer, being offered for a recurring membership. ([pronamic/wp-pronamic-pay-memberpress#93](https://github.com/pronamic/wp-pronamic-pay-memberpress/issues/93))
- MemberPress: fixed the checkout sending the member to the thank-you page without a payment when the gateway configuration does not exist. ([pronamic/wp-pronamic-pay-memberpress#87](https://github.com/pronamic/wp-pronamic-pay-memberpress/issues/87))
- MemberPress: fixed the MemberPress subscription staying enabled when the Pronamic Pay subscription is cancelled. ([pronamic/wp-pronamic-pay-memberpress#91](https://github.com/pronamic/wp-pronamic-pay-memberpress/issues/91))

#### Composer

- Changed `wp-pay-extensions/memberpress` from `v4.11.2` to `v5.0.0`.
  - Added pausing and resuming subscriptions, fixed many subscription, renewal and refund issues and changed the text domain from `pronamic_ideal` to `pronamic-pay-memberpress`.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-memberpress/releases/tag/v5.0.0
- Changed `wp-pay/core` from `v4.36.0` to `v4.37.0`.
  - Added the `pronamic_pay_subscription_mandate_payment_methods` filter.
  - Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.37.0

Full Changelog: [`v11.6.1...v11.7.0`][11.7.0]

[11.7.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v11.6.1...v11.7.0

### [11.6.1] - 2026-12-01

#### Fixed

- Pay.: fixed the payment status being requested three times for each exchange call (webhook), because the exchange controller was set up for each Pay. integration, including ING Checkout. ([pronamic/wp-pronamic-pay-pay-nl#30](https://github.com/pronamic/wp-pronamic-pay-pay-nl/pull/30))

#### Composer

- Changed `wp-pay-gateways/pay-nl` from `v4.8.0` to `v4.8.1`.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-pay-nl/releases/tag/v4.8.1

Full Changelog: [`v11.6.0...v11.6.1`][11.6.1]

[11.6.1]: https://github.com/pronamic/wp-pronamic-pay/compare/v11.6.0...v11.6.1

### [11.6.0] - 2026-12-01

#### Added

- Pay.: added support for exchange calls (webhooks), so payment statuses are also updated if the customer does not return to the website. ([pronamic/wp-pronamic-pay-pay-nl#5](https://github.com/pronamic/wp-pronamic-pay-pay-nl/issues/5))
- Pay.: added support for refunds.
- Pay.: added support for pending, expired, failed, on hold and authorized payment statuses.
- Pay.: added payment methods Visa, Mastercard and American Express.
- Pay.: added an optional token code setting for authentication.
- Pay.: the payment method status is now based on the payment methods that are active at Pay.
- Restrict Content Pro: added support for the "Change Level" feature, the Pronamic Pay subscription, including the payment mandate, is moved to the new membership and updated to the new membership level. ([pronamic/wp-pronamic-pay-restrict-content-pro#2](https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/issues/2))

#### Changed

- Pay.: switched to the Pay. Order API for payments.
- Pay.: improved error messages for denied requests and rate limiting, and added Pay. error codes to error messages. ([pronamic/wp-pronamic-pay-pay-nl#12](https://github.com/pronamic/wp-pronamic-pay-pay-nl/issues/12))
- Pay.: errors while updating the payment status are now added as payment note.
- PHP errors thrown by a gateway while starting a payment are now handled the same way as exceptions. ([pronamic/wp-pay-core#269](https://github.com/pronamic/wp-pay-core/pull/269))

#### Fixed

- Fixed duplicate HTML `id` attributes on the customer fields in the gateway test meta box. ([pronamic/wp-pay-core#270](https://github.com/pronamic/wp-pay-core/pull/270))
- Pay.: fixed empty error message if Pay. responds with an empty error detail, and duplicate text in error messages with violations.
- Restrict Content Pro: fixed changing the recurring amount of a membership in the Restrict Content Pro admin, the new amount was not stored. ([pronamic/wp-pronamic-pay-restrict-content-pro#19](https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/issues/19))
- Restrict Content Pro: fixed incorrect period of the first payment when an existing membership is renewed with auto renewal, which resulted in a second payment on the old expiration date. ([pronamic/wp-pronamic-pay-restrict-content-pro#28](https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/issues/28))
- Restrict Content Pro: fixed a possible error on a failed recurring payment without a customer user ID.

#### Composer

- Changed `wp-pay-extensions/restrict-content-pro` from `v4.11.1` to `v5.0.0`.
  - Added support for "Change Level", removed the bundled Mollie gateway and changed the text domain from `pronamic_ideal` to `pronamic-pay-restrict-content`.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/releases/tag/v5.0.0
- Changed `wp-pay-gateways/pay-nl` from `v4.7.0` to `v4.8.0`.
  - Added exchange calls (webhooks) and refunds, switched to the Pay. Order API and changed the text domain from `pronamic_ideal` to `pronamic-pay-pay-nl`.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-pay-nl/releases/tag/v4.8.0
- Changed `wp-pay/core` from `v4.35.0` to `v4.36.0`.
  - Raised the minimum PHP version to 8.3, `Plugin::start_payment()` now catches `Throwable` and fixed duplicate HTML `id` attributes in the gateway test meta box.
  - Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.36.0

Full Changelog: [`v11.5.1...v11.6.0`][11.6.0]

[11.6.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v11.5.1...v11.6.0

### [11.5.1] - 2026-11-24

#### Fixed

- Rabo Smart Pay: error messages now include the `errorMessage` when the response also has a `consumerMessage`, for example for error code 9999.
- Rabo Smart Pay: the return URL handler now only updates the payment status and adds a payment note when the signature is valid and the `order_id` parameter matches the merchant order ID of the payment. ([pronamic/wp-pronamic-pay-rabo-smart-pay#57](https://github.com/pronamic/wp-pronamic-pay-rabo-smart-pay/issues/57))

#### Composer

- Changed `wp-pay-gateways/omnikassa-2` from `v5.0.1` to `v5.0.2`.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-rabo-smart-pay/releases/tag/v5.0.2

Full Changelog: [`v11.5.0...v11.5.1`][11.5.1]

[11.5.1]: https://github.com/pronamic/wp-pronamic-pay/compare/v11.5.0...v11.5.1

### [11.5.0] - 2026-11-18

#### Changed

- Gravity Forms: the "Send Notifications Delay" setting is now limited to payment feeds that already delay notifications, in preparation for its removal in favour of notification events. ([pronamic/wp-pronamic-pay-gravityforms#58](https://github.com/pronamic/wp-pronamic-pay-gravityforms/pull/58))
- Gravity Forms: most hook callbacks are now first-class callables. Code that removes these callbacks with an array callable, such as `[ $object, 'method' ]`, no longer works.

#### Fixed

- Gravity Forms: fixed the position of the merge tag selector in the payment feed settings and renamed "Available tags" to "Frequently used tags". ([pronamic/wp-pronamic-pay-gravityforms#75](https://github.com/pronamic/wp-pronamic-pay-gravityforms/pull/75))

#### Composer

- Changed `wp-pay-extensions/gravityforms` from `v4.13.3` to `v4.14.0`.
  - Limited the "Send Notifications Delay" setting, fixed the merge tag selector position, changed the text domain from `pronamic_ideal` to `pronamic-pay-gravity-forms` and moved the admin assets to `assets/dist`.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-gravityforms/releases/tag/v4.14.0

Full Changelog: [`v11.4.0...v11.5.0`][11.5.0]

[11.5.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v11.4.0...v11.5.0

### [11.4.0] - 2026-11-17

#### Changed

- WooCommerce: renewal orders that are collected via direct debit now show "Direct Debit" as payment method title instead of the title of the subscription payment method, for example "iDEAL". ([pronamic/pronamic-pay#126](https://github.com/pronamic/pronamic-pay/issues/126))
- WooCommerce: subscriptions with automatic renewals via iDEAL or Bancontact now show "Direct Debit" as payment method to customers. ([pronamic/pronamic-pay#126](https://github.com/pronamic/pronamic-pay/issues/126))

#### Composer

- Changed `wp-pay-extensions/woocommerce` from `v4.16.0` to `v4.17.0`.
  - Renewal orders collected via direct debit and subscriptions with automatic renewals via iDEAL or Bancontact now show "Direct Debit" as payment method.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-woocommerce/releases/tag/v4.17.0

Full Changelog: [`v11.3.0...v11.4.0`][11.4.0]

[11.4.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v11.3.0...v11.4.0

### [11.3.0] - 2026-11-16

#### Changed

- Payment forms: the amount and gateway configuration are now determined from the form settings on submit instead of the posted values. The fixed amount of the payment form block is signed when the form is rendered and checked on submit, and amounts must be greater than zero.
- Payment forms: the form style is now enqueued when a form is rendered, which covers the shortcode, the block and the form post type.
- Payment forms: modernized the editor script of the payment form block.

#### Composer

- Changed `pronamic/wp-pronamic-pay-forms` from `v1.3.1` to `v1.4.0`.
  - The amount and gateway configuration are now determined from the form settings on submit, the form style is enqueued when a form is rendered and the text domain changed from `pronamic_ideal` to `pronamic-pay-forms`.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-forms/releases/tag/v1.4.0

Full Changelog: [`v11.2.1...v11.3.0`][11.3.0]

[11.3.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v11.2.1...v11.3.0

### [11.2.1] - 2026-11-11

#### Fixed

- Rabo Smart Pay: fixed refunds failing with "Object does not have `refundTransactionId` property." after Rabo Smart Pay created the refund.
- Rabo Smart Pay: fixed processing order results with a transaction without the optional `confirmedAmount` property.

#### Composer

- Changed `wp-pay-gateways/omnikassa-2` from `v5.0.0` to `v5.0.1`.
  - All properties of the Rabo Smart Pay refund response are now optional, as in the Rabo Smart Pay OpenAPI definition. The refund status is now stored as `rabo_smart_pay_refund_status` refund meta.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-rabo-smart-pay/releases/tag/v5.0.1

Full Changelog: [`v11.2.0...v11.2.1`][11.2.1]

[11.2.1]: https://github.com/pronamic/wp-pronamic-pay/compare/v11.2.0...v11.2.1

### [11.2.0] - 2026-11-04

#### Added

- Added the Pronamic Pay icon collection for the WordPress 7.1 Icon API and Icon block, with single-colour icons of popular payment methods and a "Payment method icons" block pattern.
- Rabo Smart Pay: added an optional "Bank statement reference" setting and the customer's full name to the order announcement.
- WooCommerce: added "Change Payment Method Description" and "Change Payment Method Amount" settings to gateways with recurring support.

#### Changed

- Rabo Smart Pay: switched to the new Rabo Smart Pay API domains (`api.pay.rabobank.nl` and `api.pay-sandbox.rabobank.nl`).
- Translations are now loaded just-in-time by WordPress, the `load_plugin_textdomain()` call has been removed.
- Updated `@wordpress/interactivity` to `^8.1.0`, `@wordpress/env` to `^12.1.0` and `@wordpress/scripts` to `^37.1.0`.
- Completed the Dutch (`nl_NL`) translation, including the Adyen webhook authentication, Gravity Forms NL, Pronamic Forms, Action Scheduler, Easy Digital Downloads refund and GiveWP strings.

#### Fixed

- Rabo Smart Pay: fixed refunds failing with a 404 when the access token was missing or expired, and the refund `Request-ID` header now uses a UUID v4.
- WooCommerce: fixed an admin error notice and failed scheduled action when a subscription renewal payment cannot be started.

#### Composer

- Changed `automattic/jetpack-autoloader` from `v5.0.23` to `v6.0.3`.
  - Jetpack Autoloader 6 only raises its minimum PHP version to 7.4. Version 6.0.3 hardens path handling.
  - Release notes: https://github.com/Automattic/jetpack-autoloader/blob/v6.0.3/CHANGELOG.md
- Changed `justinrainbow/json-schema` from `5.3.4` to `6.14.0`.
  - New major version of the JSON Schema validator, now required by the Adyen, Mollie, PayPal and Rabo Smart Pay gateways. An unresolvable `$ref` now throws instead of passing silently.
  - Release notes: https://github.com/jsonrainbow/json-schema/releases/tag/6.0.0
  - Release notes: https://github.com/jsonrainbow/json-schema/releases/tag/6.14.0
- Added `marc-mabe/php-enum` `v4.7.2`.
  - New dependency of `justinrainbow/json-schema` 6.
  - Release notes: https://github.com/marc-mabe/php-enum/releases/tag/v4.7.2
- Changed `pronamic/pronamic-pay-admin-reports` from `v1.1.0` to `v1.1.1`.
  - Allowed Jetpack Autoloader 6.x.
  - Release notes: https://github.com/pronamic/pronamic-pay-admin-reports/releases/tag/v1.1.1
- Added `pronamic/pronamic-pay-wp-icons` `v1.0.0`.
  - WordPress icon collection with payment method icons, registered on WordPress 7.1+ only.
  - Release notes: https://github.com/pronamic/pronamic-pay-wp-icons/releases/tag/v1.0.0
- Changed `pronamic/pronamic-wp-updater` from `v1.0.3` to `v1.0.4`.
  - Allowed Jetpack Autoloader 6.x.
  - Release notes: https://github.com/pronamic/pronamic-wp-updater/releases/tag/v1.0.4
- Changed `pronamic/wp-pronamic-forms` from `v2.1.1` to `v2.1.2`.
  - Allowed Jetpack Autoloader 6.x.
  - Release notes: https://github.com/pronamic/pronamic-forms/releases/tag/v2.1.2
- Changed `pronamic/wp-pronamic-pay-forms` from `v1.3.0` to `v1.3.1`.
  - Allowed Jetpack Autoloader 6.x.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-forms/releases/tag/v1.3.1
- Changed `wp-pay-extensions/easy-digital-downloads` from `v4.5.0` to `v4.5.1`.
  - Allowed Jetpack Autoloader 6.x.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-easy-digital-downloads/releases/tag/v4.5.1
- Changed `wp-pay-extensions/event-espresso` from `v4.4.0` to `v4.4.1`.
  - Allowed Jetpack Autoloader 6.x.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-event-espresso/releases/tag/v4.4.1
- Changed `wp-pay-extensions/formidable-forms` from `v4.5.0` to `v4.5.1`.
  - Allowed Jetpack Autoloader 6.x.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-formidable-forms/releases/tag/v4.5.1
- Changed `wp-pay-extensions/give` from `v5.0.0` to `v5.0.1`.
  - Allowed Jetpack Autoloader 6.x.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-give/releases/tag/v5.0.1
- Changed `wp-pay-extensions/gravityforms` from `v4.13.2` to `v4.13.3`.
  - Allowed Jetpack Autoloader 6.x.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-gravityforms/releases/tag/v4.13.3
- Changed `wp-pay-extensions/memberpress` from `v4.11.1` to `v4.11.2`.
  - Allowed Jetpack Autoloader 6.x.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-memberpress/releases/tag/v4.11.2
- Changed `wp-pay-extensions/restrict-content-pro` from `v4.11.0` to `v4.11.1`.
  - Allowed Jetpack Autoloader 6.x.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/releases/tag/v4.11.1
- Changed `wp-pay-extensions/woocommerce` from `v4.15.0` to `v4.16.0`.
  - Allowed Jetpack Autoloader 6.x.
  - Added "Change Payment Method Description" and "Change Payment Method Amount" settings to gateways with recurring support.
  - Uses the period stored by the "Pronamic period information for WooCommerce Subscriptions" plugin for subscription (renewal) payments.
  - Fixed an admin error notice and failed scheduled action when a subscription renewal payment cannot be started.
  - Fixed missing default gateway title when the gateway settings have not been saved yet.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-woocommerce/releases/tag/v4.15.1
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-woocommerce/releases/tag/v4.16.0
- Changed `wp-pay-gateways/adyen` from `v5.0.0` to `v5.1.0`.
  - Now requires `justinrainbow/json-schema` `^6.8`.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-adyen/releases/tag/v5.1.0
- Changed `wp-pay-gateways/mollie` from `v4.21.0` to `v4.22.0`.
  - Allowed Jetpack Autoloader 6.x and now requires `justinrainbow/json-schema` `^6.8`.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-mollie/releases/tag/v4.22.0
- Changed `wp-pay-gateways/multisafepay` from `v4.6.3` to `v4.6.4`.
  - Allowed Jetpack Autoloader 6.x.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-multisafepay/releases/tag/v4.6.4
- Changed `wp-pay-gateways/omnikassa-2` from `v4.10.0` to `v5.0.0`.
  - Allowed Jetpack Autoloader 6.x and now requires `justinrainbow/json-schema` `^6.14`.
  - Switched to the new Rabo Smart Pay API domains (`api.pay.rabobank.nl` and `api.pay-sandbox.rabobank.nl`).
  - Added an optional "Bank statement reference" gateway setting and the customer's full name to the order announcement.
  - Fixed refunds failing with a 404 when the access token was missing or expired.
  - Fixed the refund `Request-ID` header, which now uses a UUID v4 per refund request.
  - Changed the text domain to `pronamic-pay-rabo-smart-pay`, translations are now included.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-rabo-smart-pay/releases/tag/v4.11.0
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-rabo-smart-pay/releases/tag/v5.0.0
- Changed `wp-pay/fundraising` from `v3.2.7` to `v3.2.8`.
  - Allowed Jetpack Autoloader 6.x.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-fundraising/releases/tag/v3.2.8

Full Changelog: [`v11.1.0...v11.2.0`][11.2.0]

[11.2.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v11.1.0...v11.2.0

### [11.1.0] - 2026-11-02

> [!IMPORTANT]
> Adyen notifications (webhooks) now require authentication. Configure HTTP Basic authentication or an HMAC key in your Adyen configuration (and in the Adyen Customer Area), otherwise notifications are rejected and payment statuses are no longer updated automatically.

#### Security

- Adyen: notifications now require HTTP Basic authentication or an HMAC key, and are validated against the merchant account, amount and PSP reference of the payment.
- Pronamic Forms: the REST API endpoints for submissions are now only available to users who can edit submissions.

#### Added

- Adyen: added an HMAC key setting, plus an admin notice and Site Health test for Adyen configurations without webhook authentication.

#### Changed

- Adyen: the Adyen Web stylesheet is now bundled with the plugin instead of loaded from the Adyen CDN, and Adyen Web errors are now shown on the checkout page.
- Pronamic Forms: new submissions are stored with the `private` post status.

#### Fixed

- Contact Form 7: payments now include a payment line and the customer email on the billing and shipping address, as required by payment methods such as Klarna.

#### Composer

- Changed `giggsey/libphonenumber-for-php-lite` from `9.0.41` to `9.0.42`.
  - Updated phone number metadata for several regions.
  - Release notes: https://github.com/giggsey/libphonenumber-for-php-lite/releases/tag/9.0.42
- Changed `pronamic/wp-pronamic-forms` from `v2.1.0` to `v2.1.1`.
  - Restricted the submissions REST API endpoints to users who can edit submissions, and stored new submissions as private.
  - Release notes: https://github.com/pronamic/pronamic-forms/releases/tag/v2.1.1
- Changed `symfony/polyfill-mbstring` from `v1.43.0` to `v1.43.3`.
  - Fixed `mb_strwidth()`, UCS-2 and `MB_CASE_TITLE` behaviour to match ext/mbstring.
  - Release notes: https://github.com/symfony/polyfill-mbstring/releases/tag/v1.43.3
- Changed `wp-pay-extensions/contact-form-7` from `v4.2.2` to `v4.2.3`.
  - Added a payment line and the customer email on the billing and shipping address, as required by Klarna.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-contact-form-7/releases/tag/v4.2.3
- Changed `wp-pay-extensions/gravityforms` from `v4.13.1` to `v4.13.2`.
  - Simplified the checks for the legacy Gravity Forms notification methods.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-gravityforms/releases/tag/v4.13.2
- Changed `wp-pay-gateways/adyen` from `v4.10.0` to `v5.0.0`.
  - Notifications now require authentication (HTTP Basic or HMAC), added an HMAC key setting, admin notice and Site Health test, bundled the Adyen Web stylesheet and updated Adyen Web to `6.48.0`.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-adyen/releases/tag/v5.0.0

Full Changelog: [`v11.0.1...v11.1.0`][11.1.0]

[11.1.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v11.0.1...v11.1.0

### [11.0.1] - 2026-10-21
#### Fixed

- Gravity Forms: fixed compatibility with Gravity Forms 3.1.3.4.
- MemberPress: fixed subscription cancellation for payment methods without recurring support.

#### Composer

- Changed `wp-pay-extensions/gravityforms` from `v4.13.0` to `v4.13.1`.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-gravityforms/releases/tag/v4.13.1
- Changed `wp-pay-extensions/memberpress` from `v4.11.0` to `v4.11.1`.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-memberpress/releases/tag/v4.11.1

Full Changelog: [`v11.0.0...v11.0.1`][11.0.1]

[11.0.1]: https://github.com/pronamic/wp-pronamic-pay/compare/v11.0.0...v11.0.1

### [11.0.0] - 2026-09-28

#### Changed

- Require PHP 8.3, as required by the Easy Digital Downloads integration `v4.5.0`.
- Updated `Requires at least` to WordPress 6.8 in `readme.txt`, matching the plugin header and Action Scheduler 4.
- Updated `Tested up to` to WordPress 7.1.
- The GiveWP integration now requires GiveWP 3.0 or later and supports the GiveWP Visual Donation Form Builder.
- Subscription renewal pre-notifications are now sent 14 days (instead of 1 week) in advance.

#### Composer

- Changed `automattic/jetpack-autoloader` from `v5.0.21` to `v5.0.23`.
  - Class map generation keeps ignoring the root package's `exclude-from-classmap` setting (briefly applied in `v5.0.22`, reverted in `v5.0.23`).
  - Changelog: https://github.com/Automattic/jetpack-autoloader/blob/v5.0.23/CHANGELOG.md
- Changed `giggsey/libphonenumber-for-php-lite` from `9.0.30` to `9.0.40`.
  - Updated phone number metadata and fixed formatting of phone numbers created with `setRawInput()`.
  - Release notes: https://github.com/giggsey/libphonenumber-for-php-lite/releases/tag/9.0.40
- Changed `pronamic/wp-mollie` from `v1.10.1` to `v2.0.0`.
  - Moved the `due_date` property from `PaymentRequest` to `BankTransferPaymentRequest`, because Mollie only supports due dates for bank transfer payments.
  - Removed as a direct requirement; `wp-pay-gateways/mollie` requires it.
  - Release notes: https://github.com/pronamic/wp-mollie/releases/tag/v2.0.0
- Changed `pronamic/wp-money` from `2.4.5` to `2.5.0`.
  - Added an optional currency argument to `Parser::parse()`, so amounts in currencies other than EUR can be parsed.
  - Release notes: https://github.com/pronamic/wp-money/releases/tag/v2.5.0
- Changed `pronamic/wp-pronamic-forms` from `v2.0.1` to `v2.1.0`.
  - A form field with the reference `pronamic_payment_customer_email` now sets the payment and customer email address.
  - Payment descriptions are now translatable and read "Form submission {entry ID}".
  - Release notes: https://github.com/pronamic/pronamic-forms/releases/tag/v2.1.0
- Changed `woocommerce/action-scheduler` from `3.9.3` to `4.2.0`.
  - Action Scheduler 4.0 takes action arguments into account for unique actions, automatically purges failed actions after 3 months and requires WordPress 6.8.
  - Action Scheduler 4.1 fixes stuck locks, hardens schedule deserialization and reduces admin queries.
  - Action Scheduler 4.2 enforces unique action inserts atomically and fixes several admin notices.
  - Release notes: https://github.com/woocommerce/action-scheduler/releases/tag/4.0.0, https://github.com/woocommerce/action-scheduler/releases/tag/4.1.0, https://github.com/woocommerce/action-scheduler/releases/tag/4.2.0
- Changed `wp-pay-extensions/charitable` from `v4.3.5` to `v4.3.6`.
  - Donation amounts now include Fee Relief and similar extensions.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-charitable/releases/tag/v4.3.6
- Changed `wp-pay-extensions/contact-form-7` from `v4.2.1` to `v4.2.2`.
  - Uses the globally registered active payment methods instead of the default gateway payment methods.
  - Fixed totals for amounts in currencies other than EUR.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-contact-form-7/releases/tag/v4.2.2
- Changed `wp-pay-extensions/easy-digital-downloads` from `v4.4.0` to `v4.5.0`.
  - Updated the refunds flow for Easy Digital Downloads 3.x.
  - Made the gateway easier to extend from child classes.
  - Requires PHP 8.3.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-easy-digital-downloads/releases/tag/v4.5.0
- Changed `wp-pay-extensions/give` from `v4.2.5` to `v5.0.0`.
  - Rewrote the integration on top of the GiveWP 3.0+ payment gateway API, with support for the Visual Donation Form Builder.
  - Existing gateway identifiers and settings are preserved.
  - Requires GiveWP 3.0 or later.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-give/releases/tag/v5.0.0
- Changed `wp-pay-gateways/mollie` from `v4.20.0` to `v4.21.0`.
  - Uses a bank transfer payment request when setting the Mollie payment due date.
  - Release notes: https://github.com/pronamic/wp-pronamic-pay-mollie/releases/tag/v4.21.0
- Changed `wp-pay/core` from `v4.34.0` to `v4.35.0`.
  - Changed the default subscription renewal pre-notification period from 1 week to 14 days.
  - The next payment date is no longer shown for cancelled subscriptions.
  - Fixed a currency mismatch exception for payment lines in currencies other than EUR.
  - Fixed errors for payments and subscriptions whose post no longer exists.
  - Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.35.0

Full set of changes: [`10.2.0...11.0.0`][11.0.0]

[11.0.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v10.2.0...v11.0.0

### [10.2.0] - 2026-07-31

#### Changed

- Updated the plugin description to refer to "iDEAL | Wero" as part of the iDEAL rebranding.
- Updated `Requires at least` to WordPress 6.8 in the plugin header.

#### Composer

- Changed `pronamic/pronamic-pay-admin-reports` from `v1.0.1` to `v1.1.0`.
	- Added compatibility with Action Scheduler 4.0.
	- Release notes: https://github.com/pronamic/pronamic-pay-admin-reports/releases/tag/v1.1.0
- Changed `pronamic/pronamic-pay-default-payment-methods` from `v1.0.1` to `v1.1.0`.
	- Added online banking payment methods for the Czech Republic (CZ) and Slovakia (SK).
	- Release notes: https://github.com/pronamic/pronamic-pay-default-payment-methods/releases/tag/v1.1.0
- Changed `woocommerce/action-scheduler` requirement from `^3.9` to `^3.9 || ^4.0`.
	- Allows installation alongside plugins that ship Action Scheduler 4.0.
- Changed `wp-pay-extensions/event-espresso` from `v4.3.4` to `v4.4.0`.
	- Added compatibility with Action Scheduler 4.0.
	- Release notes: https://github.com/pronamic/wp-pronamic-pay-event-espresso/releases/tag/v4.4.0
- Changed `wp-pay-extensions/gravityforms` from `v4.12.1` to `v4.13.0`.
	- Added country name validation when saving an entry post.
	- Hardened role assignment from payment feeds.
	- Added compatibility with Action Scheduler 4.0.
	- Release notes: https://github.com/pronamic/wp-pronamic-pay-gravityforms/releases/tag/v4.13.0
- Changed `wp-pay-extensions/memberpress` from `v4.10.0` to `v4.11.0`.
	- Removed the unused `memberpress_subscription_transition_status()` method.
	- Added compatibility with Action Scheduler 4.0.
	- Release notes: https://github.com/pronamic/wp-pronamic-pay-memberpress/releases/tag/v4.11.0
- Changed `wp-pay-extensions/restrict-content-pro` from `v4.10.1` to `v4.11.0`.
	- Added compatibility with Action Scheduler 4.0.
	- Release notes: https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/releases/tag/v4.11.0
- Changed `wp-pay-extensions/woocommerce` from `v4.14.2` to `v4.15.0`.
	- Added compatibility with Action Scheduler 4.0.
	- Release notes: https://github.com/pronamic/wp-pronamic-pay-woocommerce/releases/tag/v4.15.0
- Changed `wp-pay-gateways/adyen` from `v4.9.0` to `v4.10.0`.
	- Added online banking payment methods for the Czech Republic (CZ) and Slovakia (SK).
	- Release notes: https://github.com/pronamic/wp-pronamic-pay-adyen/releases/tag/v4.10.0
- Changed `wp-pay-gateways/buckaroo` from `v4.5.1` to `v4.6.0`.
	- Added Belfius, EPS, KBC and Pay by Bank payment methods.
	- Release notes: https://github.com/pronamic/wp-pronamic-pay-buckaroo/releases/tag/v4.6.0
- Changed `wp-pay-gateways/mollie` from `v4.19.0` to `v4.20.0`.
	- Deferred webhook processing with Action Scheduler.
	- Set the timezone for due date calculation.
	- Added compatibility with Action Scheduler 4.0.
	- Release notes: https://github.com/pronamic/wp-pronamic-pay-mollie/releases/tag/v4.20.0
- Changed `wp-pay/core` from `v4.33.0` to `v4.34.0`.
	- Synced the `refunded_amount` currency with `total_amount` when the refunded amount is zero.
	- Added compatibility with Action Scheduler 4.0.
	- Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.34.0

Full set of changes: [`10.1.0...10.2.0`][10.2.0]

[10.2.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v10.1.0...v10.2.0

### [10.1.0] - 2026-05-13

#### Changed

- Updated `Requires at least` to WordPress 6.7 and `Tested up to` to WordPress 6.9.

#### Removed

- Removed unused PayPal gateway Composer dependency (`wp-pay-gateways/paypal`).

#### Composer

- Added `pronamic/pronamic-pay-default-payment-methods` `v1.0.1`.
	- Updated iDEAL QR payment method name to "iDEAL | Wero QR".
	- Release notes: https://github.com/pronamic/pronamic-pay-default-payment-methods/releases/tag/v1.0.1
- Changed `pronamic/wp-pronamic-pay-forms` from `dev-main` to `v1.3.0`.
	- Upgraded payment-form block to apiVersion 3 with block.json schema validation.
	- Added plugin bootstrap file with proper plugin headers and autoloader support.
	- Release notes: https://github.com/pronamic/wp-pronamic-pay-forms/releases/tag/v1.3.0
- Changed `wp-pay-extensions/formidable-forms` from `v4.4.4` to `v4.5.0`.
	- Added namespace declaration and strict types to improve code quality.
	- Registered form action via filter hook for improved extensibility.
	- Bumped Formidable plugin requirement to `^6.24`.
	- Release notes: https://github.com/pronamic/wp-pronamic-pay-formidable-forms/releases/tag/v4.5.0
- Changed `wp-pay-extensions/restrict-content-pro` from `v4.9.0` to `v4.10.1`.
	- Added support for "Pay by Bank" payment method.
	- Fixed text domain for Mollie integration manual URL.
	- Release notes: https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/releases/tag/v4.10.1
- Changed `wp-pay/core` from `v4.32.0` to `v4.33.0`.
	- Added `pronamic_pay_register_payment_methods` action to register payment methods in plugin space.
	- Moved default payment method registration into the `pronamic/pronamic-pay-default-payment-methods` package.
	- Removed temporary iDEAL rebranding override.
	- Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.33.0

Full set of changes: [`10.0.0...10.1.0`][10.1.0]

[10.1.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v10.0.0...v10.1.0

### [10.0.0] - 2026-04-01

#### Added

- Added Pronamic Forms plugin bootstrapping and module loading.
- Added script translation loading for registered Pronamic Forms blocks.

#### Changed

- Updated release build pipeline to use the `build/pronamic-ideal` target and generate block assets/manifests during packaging.
- Refreshed translation source and compiled language files.

#### Composer

- Added `pronamic/wp-pronamic-forms` `^2.0`.
- Changed `pronamic/wp-datetime` from `v2.1.0` to `v2.2.0`.
  Release notes: https://github.com/pronamic/wp-datetime/releases/tag/v2.2.0
- Changed `wp-pay-extensions/gravityforms` from `v4.11.0` to `v4.12.0`.
  Release notes: https://github.com/pronamic/wp-pronamic-pay-gravityforms/releases/tag/v4.12.0
- Changed `wp-pay-gateways/buckaroo` from `v4.4.1` to `v4.5.0`.
  Release notes: https://github.com/pronamic/wp-pronamic-pay-buckaroo/releases/tag/v4.5.0
- Changed `wp-pay/core` from `v4.30.0` to `v4.32.0`.
  Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.32.0

Full set of changes: [`9.20.0...10.0.0`][10.0.0]

[10.0.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.20.0...v10.0.0

### [9.20.0] - 2026-01-27

#### Composer

- Changed `wp-pay-extensions/memberpress` from `v4.9.0` to `v4.10.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-memberpress/releases/tag/v4.10.0
- Changed `wp-pay-gateways/mollie` from `v4.18.0` to `v4.19.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-mollie/releases/tag/v4.19.0
- Changed `wp-pay/core` from `v4.29.0` to `v4.30.0`.
	Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.30.0

Full set of changes: [`9.19.0...9.20.0`][9.20.0]

[9.20.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.19.0...v9.20.0

### [9.19.0] - 2026-01-05

#### Composer

- Removed `wp-pay-gateways/ogone` `^4.8`.
- Changed `automattic/jetpack-autoloader` from `v5.0.13` to `v5.0.15`.
	Release notes: https://github.com/Automattic/jetpack-autoloader/releases/tag/v5.0.15
- Changed `pronamic/wp-number` from `v1.3.3` to `v1.4.0`.
	Release notes: https://github.com/pronamic/wp-number/releases/tag/v1.4.0
- Changed `pronamic/wp-pay-logos` from `v2.2.3` to `v2.3.2`.
	Release notes: https://github.com/pronamic/wp-pay-logos/releases/tag/v2.3.2
- Changed `pronamic/wp-pronamic-pay-forms` from `v1.1.4` to `v1.2.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-forms/releases/tag/v1.2.0
- Changed `wp-pay-extensions/contact-form-7` from `v4.1.2` to `v4.2.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-contact-form-7/releases/tag/v4.2.0
- Changed `wp-pay-extensions/easy-digital-downloads` from `v4.3.7` to `v4.4.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-easy-digital-downloads/releases/tag/v4.4.0
- Changed `wp-pay-extensions/gravityforms` from `v4.10.2` to `v4.11.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-gravityforms/releases/tag/v4.11.0
- Changed `wp-pay-extensions/memberpress` from `v4.8.5` to `v4.9.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-memberpress/releases/tag/v4.9.0
- Changed `wp-pay-extensions/restrict-content-pro` from `v4.8.0` to `v4.9.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/releases/tag/v4.9.0
- Changed `wp-pay-extensions/woocommerce` from `v4.13.0` to `v4.14.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-woocommerce/releases/tag/v4.14.0
- Changed `wp-pay-gateways/adyen` from `v4.8.0` to `v4.9.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-adyen/releases/tag/v4.9.0
- Changed `wp-pay-gateways/mollie` from `v4.17.0` to `v4.18.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-mollie/releases/tag/v4.18.0
- Changed `wp-pay-gateways/omnikassa-2` from `v4.9.2` to `v4.10.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-rabo-smart-pay/releases/tag/v4.10.0
- Changed `wp-pay-gateways/pay-nl` from `v4.6.1` to `v4.7.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-pay-nl/releases/tag/v4.7.0
- Changed `wp-pay/core` from `v4.28.0` to `v4.29.0`.
	Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.29.0

Full set of changes: [`9.18.1...9.19.0`][9.19.0]

[9.19.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.18.1...v9.19.0

### [9.18.1] - 2025-11-17

#### Composer

- Changed `automattic/jetpack-autoloader` from `v5.0.12` to `v5.0.13`.
	Release notes: https://github.com/Automattic/jetpack-autoloader/releases/tag/v5.0.13
- Changed `pronamic/wp-mollie` from `v1.10.0` to `v1.10.1`.
	Release notes: https://github.com/pronamic/wp-mollie/releases/tag/v1.10.1
- Changed `wp-pay-extensions/restrict-content-pro` from `v4.7.2` to `v4.8.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/releases/tag/v4.8.0
- Changed `wp-pay-gateways/mollie` from `v4.16.3` to `v4.17.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-mollie/releases/tag/v4.17.0
- Changed `wp-pay/core` from `v4.27.1` to `v4.28.0`.
	Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.28.0

Full set of changes: [`9.18.0...9.18.1`][9.18.1]

[9.18.1]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.18.0...v9.18.1

### [9.18.0] - 2025-11-11

#### Composer

- Changed `automattic/jetpack-autoloader` from `v5.0.10` to `v5.0.12`.
	Release notes: https://github.com/Automattic/jetpack-autoloader/releases/tag/v5.0.12
- Changed `pronamic/wp-pronamic-pay-forms` from `v1.1.3` to `v1.1.4`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-forms/releases/tag/v1.1.4
- Changed `wp-pay-extensions/charitable` from `v4.3.4` to `v4.3.5`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-charitable/releases/tag/v4.3.5
- Changed `wp-pay-extensions/contact-form-7` from `v4.1.1` to `v4.1.2`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-contact-form-7/releases/tag/v4.1.2
- Changed `wp-pay-extensions/easy-digital-downloads` from `v4.3.6` to `v4.3.7`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-easy-digital-downloads/releases/tag/v4.3.7
- Changed `wp-pay-extensions/event-espresso` from `v4.3.3` to `v4.3.4`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-event-espresso/releases/tag/v4.3.4
- Changed `wp-pay-extensions/formidable-forms` from `v4.4.3` to `v4.4.4`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-formidable-forms/releases/tag/v4.4.4
- Changed `wp-pay-extensions/give` from `v4.2.4` to `v4.2.5`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-give/releases/tag/v4.2.5
- Changed `wp-pay-extensions/gravityforms` from `v4.10.1` to `v4.10.2`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-gravityforms/releases/tag/v4.10.2
- Changed `wp-pay-extensions/memberpress` from `v4.8.4` to `v4.8.5`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-memberpress/releases/tag/v4.8.5
- Changed `wp-pay-extensions/ninjaforms` from `v3.3.3` to `v3.3.4`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-ninjaforms/releases/tag/v3.3.4
- Changed `wp-pay-extensions/restrict-content-pro` from `v4.7.1` to `v4.7.2`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/releases/tag/v4.7.2
- Changed `wp-pay-gateways/adyen` from `v4.7.0` to `v4.8.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-adyen/releases/tag/v4.8.0
- Changed `wp-pay-gateways/buckaroo` from `v4.4.0` to `v4.4.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-buckaroo/releases/tag/v4.4.1
- Changed `wp-pay-gateways/ems-e-commerce` from `v4.4.2` to `v4.4.3`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-ems-e-commerce/releases/tag/v4.4.3
- Changed `wp-pay-gateways/mollie` from `v4.16.2` to `v4.16.3`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-mollie/releases/tag/v4.16.3
- Changed `wp-pay-gateways/multisafepay` from `v4.6.1` to `v4.6.2`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-multisafepay/releases/tag/v4.6.2
- Changed `wp-pay-gateways/ogone` from `v4.8.0` to `v4.8.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-ingenico/releases/tag/v4.8.1
- Changed `wp-pay-gateways/omnikassa-2` from `v4.9.1` to `v4.9.2`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-rabo-smart-pay/releases/tag/v4.9.2
- Changed `wp-pay-gateways/pay-nl` from `v4.6.0` to `v4.6.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-pay-nl/releases/tag/v4.6.1

Full set of changes: [`9.17.2...9.18.0`][9.18.0]

[9.18.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.17.2...v9.18.0

### [9.17.2] - 2025-09-17

#### Changed

- Improved payment lines support for Mollie.

#### Composer

- Changed `automattic/jetpack-autoloader` from `v5.0.9` to `v5.0.10`.
	Release notes: https://github.com/Automattic/jetpack-autoloader/releases/tag/v5.0.10
- Changed `wp-pay-extensions/memberpress` from `v4.8.3` to `v4.8.4`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-memberpress/releases/tag/v4.8.4
- Changed `wp-pay-extensions/restrict-content-pro` from `v4.7.0` to `v4.7.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/releases/tag/v4.7.1
- Changed `wp-pay-gateways/mollie` from `v4.16.1` to `v4.16.2`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-mollie/releases/tag/v4.16.2
- Changed `wp-pay/core` from `v4.27.0` to `v4.27.1`.
	Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.27.1

Full set of changes: [`9.17.1...9.17.2`][9.17.2]

[9.17.2]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.17.1...v9.17.2

### [9.17.1] - 2025-08-26

#### Composer

- Changed `wp-pay-gateways/mollie` from `v4.16.0` to `v4.16.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-mollie/releases/tag/v4.16.1

Full set of changes: [`9.17.0...9.17.1`][9.17.1]

[9.17.1]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.17.0...v9.17.1

### [9.17.0] - 2025-08-22

#### Changed

- Require PHP 8.2.

#### Removed

- Removed iDEAL Advanced integrations.
- Removed iDEL Basic integrations.

#### Composer

- Removed `wp-pay-gateways/ideal` `^4.1`.
- Removed `wp-pay-gateways/ideal-advanced-v3` `^4.3`.
- Removed `wp-pay-gateways/ideal-basic` `^4.3`.
- Changed `php` from `>=8.1` to `>=8.2`.
- Changed `automattic/jetpack-autoloader` from `v5.0.7` to `v5.0.9`.
	Release notes: https://github.com/Automattic/jetpack-autoloader/releases/tag/v5.0.9
- Changed `pronamic/wp-mollie` from `v1.9.0` to `v1.10.0`.
	Release notes: https://github.com/pronamic/wp-mollie/releases/tag/v1.10.0
- Changed `woocommerce/action-scheduler` from `3.9.2` to `3.9.3`.
	Release notes: https://github.com/woocommerce/action-scheduler/releases/tag/3.9.3
- Changed `wp-pay-extensions/restrict-content-pro` from `v4.6.3` to `v4.7.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/releases/tag/v4.7.0
- Changed `wp-pay-extensions/woocommerce` from `v4.12.1` to `v4.13.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-woocommerce/releases/tag/v4.13.0
- Changed `wp-pay-gateways/adyen` from `v4.6.1` to `v4.7.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-adyen/releases/tag/v4.7.0
- Changed `wp-pay-gateways/mollie` from `v4.15.0` to `v4.16.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-mollie/releases/tag/v4.16.0
- Changed `wp-pay/core` from `v4.26.0` to `v4.27.0`.
	Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.27.0

Full set of changes: [`9.16.0...9.17.0`][9.17.0]

[9.17.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.16.0...v9.17.0

### [9.16.0] - 2025-06-19

#### Removed

- Removed support for ICEPAY ([4189a5f](https://github.com/pronamic/wp-pronamic-pay/commit/4189a5fa03abb93373e22555357d8e404144b612))

#### Composer

- Removed `wp-pay-gateways/icepay` `^4.3`.
- Changed `automattic/jetpack-autoloader` from `v3.1.3` to `v5.0.7`.
	Release notes: https://github.com/Automattic/jetpack-autoloader/releases/tag/v5.0.7
- Changed `pronamic/pronamic-pay-admin-reports` from `v1.0.0` to `v1.0.1`.
	Release notes: https://github.com/pronamic/pronamic-pay-admin-reports/releases/tag/v1.0.1
- Changed `pronamic/pronamic-wp-updater` from `v1.0.2` to `v1.0.3`.
	Release notes: https://github.com/pronamic/pronamic-wp-updater/releases/tag/v1.0.3
- Changed `pronamic/wp-mollie` from `v1.8.0` to `v1.9.0`.
	Release notes: https://github.com/pronamic/wp-mollie/releases/tag/v1.9.0
- Changed `wp-pay-extensions/contact-form-7` from `v4.0.1` to `v4.1.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-contact-form-7/releases/tag/v4.1.1
- Changed `wp-pay-extensions/event-espresso` from `v4.3.2` to `v4.3.3`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-event-espresso/releases/tag/v4.3.3
- Changed `wp-pay-extensions/gravityforms` from `v4.9.0` to `v4.10.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-gravityforms/releases/tag/v4.10.1
- Changed `wp-pay-extensions/memberpress` from `v4.8.2` to `v4.8.3`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-memberpress/releases/tag/v4.8.3
- Changed `wp-pay-extensions/restrict-content-pro` from `v4.6.2` to `v4.6.3`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/releases/tag/v4.6.3
- Changed `wp-pay-extensions/woocommerce` from `v4.11.0` to `v4.12.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-woocommerce/releases/tag/v4.12.1
- Changed `wp-pay-gateways/adyen` from `v4.5.2` to `v4.6.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-adyen/releases/tag/v4.6.1
- Changed `wp-pay-gateways/buckaroo` from `v4.3.5` to `v4.4.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-buckaroo/releases/tag/v4.4.0
- Changed `wp-pay-gateways/mollie` from `v4.14.1` to `v4.15.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-mollie/releases/tag/v4.15.0
- Changed `wp-pay-gateways/multisafepay` from `v4.5.1` to `v4.6.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-multisafepay/releases/tag/v4.6.1
- Changed `wp-pay-gateways/ogone` from `v4.7.1` to `v4.8.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-ingenico/releases/tag/v4.8.0
- Changed `wp-pay-gateways/omnikassa-2` from `v4.9.0` to `v4.9.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-rabo-smart-pay/releases/tag/v4.9.1
- Changed `wp-pay-gateways/pay-nl` from `v4.5.7` to `v4.6.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-pay-nl/releases/tag/v4.6.0
- Changed `wp-pay/core` from `v4.25.0` to `v4.26.0`.
	Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.26.0
- Changed `wp-pay/fundraising` from `v3.2.6` to `v3.2.7`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-fundraising/releases/tag/v3.2.7

Full set of changes: [`9.15.1...9.16.0`][9.16.0]

[9.16.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.15.1...v9.16.0

### [9.15.1] - 2025-03-03

#### Commits

- Fixed fatal error with Contact Form 7 due to incorrect file path. ([#24](https://github.com/pronamic/wp-pronamic-pay-contact-form-7/issues/24))

#### Composer

- Changed `wp-pay-extensions/contact-form-7` from `v4.0.0` to `v4.0.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-contact-form-7/releases/tag/v4.0.1

Full set of changes: [`9.15.0...9.15.1`][9.15.1]

[9.15.1]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.15.0...v9.15.1

### [9.15.0] - 2025-02-28

#### Composer

- Changed `wp-pay-extensions/contact-form-7` from `v3.7.0` to `v4.0.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-contact-form-7/releases/tag/v4.0.0

Full set of changes: [`9.14.1...9.15.0`][9.15.0]

[9.15.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.14.1...v9.15.0

### [9.14.1] - 2025-02-25

#### Changed

- Improved Mollie error handling when updating subscription mandate. ([8f03de5](https://github.com/pronamic/wp-pronamic-pay-mollie/commit/8f03de511ccf3ebb0223919dd7fcf6185e4e9c3c))
- Removed iDEAL issuer selection for Rabo Smart Pay. ([9916e49](https://github.com/pronamic/wp-pronamic-pay-rabo-smart-pay/commit/9916e49529d25cb61e3a669c5774acb8a9d62b1c))

#### Composer

- Changed `wp-pay-gateways/mollie` from `v4.14.0` to `v4.14.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-mollie/releases/tag/v4.14.1
- Changed `wp-pay-gateways/omnikassa-2` from `v4.8.0` to `v4.9.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-rabo-smart-pay/releases/tag/v4.9.0

Full set of changes: [`9.14.0...9.14.1`][9.14.1]

[9.14.1]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.14.0...v9.14.1

### [9.14.0] - 2025-02-14

#### Removed

- Removed ING - iDEAL Advanced. ([46aff99](https://github.com/pronamic/wp-pronamic-pay/commit/46aff99d6fdf1bc63655f8437d3ca88e184921ea))
- Removed ING - iDEAL Basic. ([60c646f](https://github.com/pronamic/wp-pronamic-pay/commit/60c646f765bb560de8d52899a0bba246ffcc1eb3))
- Removed ING - iDEAL Advanced - Old platform. ([b5dbba6](https://github.com/pronamic/wp-pronamic-pay/commit/b5dbba64ec1b35dee02491fe8df728cec92a95db))
- Removed Rabobank - iDEAL Professional. ([036c644](https://github.com/pronamic/wp-pronamic-pay/commit/036c644e711ccb039012d9501ce4faff0ccfb9ab))
- Removed ABN AMRO - iDEAL Zelfbouw. ([c158f32](https://github.com/pronamic/wp-pronamic-pay/commit/c158f324e3a99204b2865d1ff3c6e77901f033b1))
- Removed Deutsche Bank - iDEAL Expert. ([55ff42c](https://github.com/pronamic/wp-pronamic-pay/commit/55ff42cf529ea16c4253aea27cad78225eccd517))
- Removed Sisow - iDEAL Basic. ([70e4ba1](https://github.com/pronamic/wp-pronamic-pay/commit/70e4ba1cde1f53aca84d7ba1f64f046b4cb4407b))

#### Composer

- Added `pronamic/wp-pay-logos` `^2.2`.
- Changed `pronamic/wp-mollie` from `v1.7.0` to `v1.8.0`.
	Release notes: https://github.com/pronamic/wp-mollie/releases/tag/v1.8.0
- Changed `woocommerce/action-scheduler` from `3.9.0` to `3.9.2`.
	Release notes: https://github.com/woocommerce/action-scheduler/releases/tag/3.9.2
- Changed `wp-pay-extensions/charitable` from `v4.3.3` to `v4.3.4`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-charitable/releases/tag/v4.3.4
- Changed `wp-pay-extensions/gravityforms` from `v4.8.1` to `v4.9.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-gravityforms/releases/tag/v4.9.0
- Changed `wp-pay-extensions/woocommerce` from `v4.10.0` to `v4.11.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-woocommerce/releases/tag/v4.11.0
- Changed `wp-pay-gateways/adyen` from `v4.5.1` to `v4.5.2`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-adyen/releases/tag/v4.5.2
- Changed `wp-pay-gateways/ems-e-commerce` from `v4.4.1` to `v4.4.2`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-ems-e-commerce/releases/tag/v4.4.2
- Changed `wp-pay-gateways/mollie` from `v4.13.0` to `v4.14.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-mollie/releases/tag/v4.14.0
- Changed `wp-pay/core` from `v4.24.0` to `v4.25.0`.
	Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.25.0

Full set of changes: [`9.13.0...9.14.0`][9.14.0]

[9.14.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.13.0...v9.14.0

### [9.13.0] - 2024-12-18

#### Added

- Core - Show license admin notice only on dashboard and Pronamic Pay pages. ([eff26a4](https://github.com/pronamic/wp-pay-core/commit/eff26a47e6c5a1e6759ff8fbf7db652d0d45dde4))
- Core - Prevent payments for subscription payment method changes from updating subscription status. ([cfccc0b](https://github.com/pronamic/wp-pay-core/commit/cfccc0b893f7a1fdaa2ea7cfeccd6637b90171d1))
- Mollie - Added support for Klarna payment method https://github.com/pronamic/wp-pronamic-pay-mollie/issues/57. ([41ec79e](https://github.com/pronamic/wp-mollie/commit/41ec79e3f41a6335046e0f5b9804d00c0d37df1c))
- Rabo Smart Pay - Added support for `skipHppResultPage` parameter. ([f542395](https://github.com/pronamic/wp-pronamic-pay-rabo-smart-pay/commit/f54239595e294b40736f32f6fd860769c21cb853))
- WooCommerce - Added setting "Show iDEAL issuers", since the launch of the new iDEAL 2.0 platform, it is recommended to no longer show the iDEAL issuer selection field on the WooCommerce checkout form.

#### Changed

- Contact Form 7 - Store submissions with Flamingo when redirected for payment. ([6cbdb96](https://github.com/pronamic/wp-pronamic-pay-contact-form-7/commit/6cbdb962f6f7946383e9b07829ff64d0fe685fa9))
- Mollie - Format phone number in E164 format. ([170252d](https://github.com/pronamic/wp-pronamic-pay-mollie/commit/170252dbfb0412cb63eaa84f2a2eaff15c624507))
- WooCommerce - Orders paid via the direct debit (SEPA) payment method will now have the status 'on-hold' instead of 'pending'. This status ensures that customers cannot (re)pay for the order during the direct debit, which can take several days to process.

#### Composer

- Changed `automattic/jetpack-autoloader` from `v3.1.0` to `v3.1.3`.
	Release notes: https://github.com/Automattic/jetpack-autoloader/releases/tag/v3.1.3
- Changed `composer/installers` from `v2.3.0` to `v2.3.0`.
	Release notes: https://github.com/composer/installers/releases/tag/v2.3.0
- Changed `pronamic/wp-datetime` from `v2.1.7` to `v2.1.8`.
	Release notes: https://github.com/pronamic/wp-datetime/releases/tag/v2.1.8
- Changed `pronamic/wp-gravityforms-nl` from `v3.0.9` to `v3.0.10`.
	Release notes: https://github.com/pronamic/wp-gravityforms-nl/releases/tag/v3.0.10
- Changed `pronamic/wp-html` from `v2.2.1` to `v2.2.2`.
	Release notes: https://github.com/pronamic/wp-html/releases/tag/v2.2.2
- Changed `pronamic/wp-http` from `v1.2.3` to `v1.2.4`.
	Release notes: https://github.com/pronamic/wp-http/releases/tag/v1.2.4
- Changed `pronamic/wp-mollie` from `v1.6.0` to `v1.7.0`.
	Release notes: https://github.com/pronamic/wp-mollie/releases/tag/v1.7.0
- Changed `pronamic/wp-money` from `v2.4.3` to `v2.4.4`.
	Release notes: https://github.com/pronamic/wp-money/releases/tag/v2.4.4
- Changed `pronamic/wp-number` from `v1.3.2` to `v1.3.3`.
	Release notes: https://github.com/pronamic/wp-number/releases/tag/v1.3.3
- Changed `pronamic/wp-pronamic-pay-forms` from `v1.1.2` to `v1.1.3`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-forms/releases/tag/v1.1.3
- Changed `woocommerce/action-scheduler` from `3.8.2` to `3.9.0`.
	Release notes: https://github.com/woocommerce/action-scheduler/releases/tag/3.9.0
- Changed `wp-pay-extensions/contact-form-7` from `v3.6.0` to `v3.7.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-contact-form-7/releases/tag/v3.7.0
- Changed `wp-pay-extensions/easy-digital-downloads` from `v4.3.5` to `v4.3.6`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-easy-digital-downloads/releases/tag/v4.3.6
- Changed `wp-pay-extensions/event-espresso` from `v4.3.1` to `v4.3.2`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-event-espresso/releases/tag/v4.3.2
- Changed `wp-pay-extensions/formidable-forms` from `v4.4.2` to `v4.4.3`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-formidable-forms/releases/tag/v4.4.3
- Changed `wp-pay-extensions/give` from `v4.2.3` to `v4.2.4`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-give/releases/tag/v4.2.4
- Changed `wp-pay-extensions/gravityforms` from `v4.8.0` to `v4.8.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-gravityforms/releases/tag/v4.8.1
- Changed `wp-pay-extensions/memberpress` from `v4.8.1` to `v4.8.2`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-memberpress/releases/tag/v4.8.2
- Changed `wp-pay-extensions/ninjaforms` from `v3.3.2` to `v3.3.3`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-ninjaforms/releases/tag/v3.3.3
- Changed `wp-pay-extensions/woocommerce` from `v4.9.1` to `v4.10.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-woocommerce/releases/tag/v4.10.0
- Changed `wp-pay-gateways/buckaroo` from `v4.3.4` to `v4.3.5`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-buckaroo/releases/tag/v4.3.5
- Changed `wp-pay-gateways/ems-e-commerce` from `v4.4.0` to `v4.4.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-ems-e-commerce/releases/tag/v4.4.1
- Changed `wp-pay-gateways/icepay` from `v4.3.7` to `v4.3.8`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-icepay/releases/tag/v4.3.8
- Changed `wp-pay-gateways/ideal` from `v4.1.3` to `v4.1.4`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-ideal/releases/tag/v4.1.4
- Changed `wp-pay-gateways/ideal-advanced-v3` from `v4.3.7` to `v4.3.8`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-ideal-advanced-v3/releases/tag/v4.3.8
- Changed `wp-pay-gateways/ideal-basic` from `v4.3.6` to `v4.3.7`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-ideal-basic/releases/tag/v4.3.7
- Changed `wp-pay-gateways/mollie` from `v4.12.0` to `v4.13.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-mollie/releases/tag/v4.13.0
- Changed `wp-pay-gateways/multisafepay` from `v4.5.0` to `v4.5.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-multisafepay/releases/tag/v4.5.1
- Changed `wp-pay-gateways/ogone` from `v4.7.0` to `v4.7.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-ingenico/releases/tag/v4.7.1
- Changed `wp-pay-gateways/omnikassa-2` from `v4.7.2` to `v4.8.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-rabo-smart-pay/releases/tag/v4.8.0
- Changed `wp-pay-gateways/pay-nl` from `v4.5.6` to `v4.5.7`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-pay-nl/releases/tag/v4.5.7
- Changed `wp-pay-gateways/paypal` from `v2.3.6` to `v2.3.7`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-paypal/releases/tag/v2.3.7
- Changed `wp-pay/core` from `v4.22.1` to `v4.24.0`.
	Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.24.0
- Changed `wp-pay/fundraising` from `v3.2.5` to `v3.2.6`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-fundraising/releases/tag/v3.2.6

Full set of changes: [`9.12.1...9.13.0`][9.13.0]

[9.13.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.12.1...v9.13.0

### [9.12.1] - 2024-09-27

#### Fixed

- Fixed active subscription put 'On Hold' by expired first payment. ([#194](https://github.com/pronamic/wp-pay-core/issues/194))
- Fixed infinite loop when activating Restrict Content Pro subscription with past expiry date. ([#26](https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/issues/26))
- Improved updating MemberPress subscription gateway only on payment method changes. ([#22](https://github.com/pronamic/wp-pronamic-pay-memberpress/issues/22))

#### Changed

- Use directory name as plugin dependencies slug. ([#388](https://github.com/pronamic/wp-pronamic-pay/issues/388))
- Only show admin tour within first day after plugin installation. ([#186](https://github.com/pronamic/wp-pay-core/issues/186))

#### Composer

- Changed `woocommerce/action-scheduler` from `3.8.1` to `3.8.2`.
	Release notes: https://github.com/woocommerce/action-scheduler/releases/tag/3.8.2
- Changed `wp-pay-extensions/memberpress` from `v4.8.0` to `v4.8.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-memberpress/releases/tag/v4.8.1
- Changed `wp-pay-extensions/restrict-content-pro` from `v4.6.1` to `v4.6.2`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/releases/tag/v4.6.2
- Changed `wp-pay/core` from `v4.22.0` to `v4.22.1`.
	Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.22.1

Full set of changes: [`9.12.0...9.12.1`][9.12.1]

[9.12.1]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.12.0...v9.12.1

### [9.12.0] - 2024-09-10

#### Removed

- Removed VAT number validation from core. ([#189](https://github.com/pronamic/wp-pay-core/issues/189))

#### Changed

- Update subscription action links UI ([#180](https://github.com/pronamic/wp-pay-core/pull/180))
- Always show 'Disable Recurring Payments' setting. ([#165](https://github.com/pronamic/wp-pay-core/issues/165))
- Added plugin information to MultiSafepay redirect transaction request. ([#5](https://github.com/pronamic/wp-pronamic-pay-multisafepay/issues/5))

#### Composer

- Changed `automattic/jetpack-autoloader` from `v3.0.9` to `v3.1.0`.
	Release notes: https://github.com/Automattic/jetpack-autoloader/releases/tag/v3.1.0
- Changed `wp-pay-gateways/multisafepay` from `v4.4.0` to `v4.5.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-multisafepay/releases/tag/v4.5.0
- Changed `wp-pay/core` from `v4.21.1` to `v4.22.0`.
	Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.22.0

Full set of changes: [`9.11.1...9.12.0`][9.12.0]

[9.12.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.11.1...v9.12.0

### [9.11.1] - 2024-08-01

#### Fixed

- Fixed calculated number of subscription periods created falling outside optional phase end date. ([0364e4f](https://github.com/pronamic/wp-pay-core/commit/0364e4f31d38c53b09e5a4505d7a7e1a2778beac))
- Fixed time difference between Restrict Content Pro membership and subscription next payment date. ([2242a69](https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/commit/2242a692287f637cf3422159051988ee5b62face))
- Tested up to: 6.6 ([977a350](https://github.com/pronamic/wp-pronamic-pay/commit/977a3501e0860448e234b3fcb15626dc71817dae))

#### Composer

- Changed `wp-pay-extensions/restrict-content-pro` from `v4.6.0` to `v4.6.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/releases/tag/v4.6.1
- Changed `wp-pay/core` from `v4.21.0` to `v4.21.1`.
	Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.21.1

Full set of changes: [`9.11.0...9.11.1`][9.11.1]

[9.11.1]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.11.0...v9.11.1

### [9.11.0] - 2024-07-25

#### Added

- Added support for Restrict Content Pro payment method updates. ([c056a4d](https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/commit/c056a4deef669cc4c21ed9191ca8dc62a9786ae2))

#### Changed

- Send MemberPress refund notices also for chargebacks. ([024dd78](https://github.com/pronamic/wp-pronamic-pay-memberpress/commit/024dd78b533b12c8183b8872cd4d3d2f2efb5cde))
- Use bundled images instead of https://cdn.wp-pay.org/. ([5d9bed0](https://github.com/pronamic/wp-pay-core/commit/5d9bed040df3dcae9eea819ace6acb4ce2b31ee7))

#### Composer

- Changed `automattic/jetpack-autoloader` from `v3.0.8` to `v3.0.9`.
	Release notes: https://github.com/Automattic/jetpack-autoloader/releases/tag/v3.0.9
- Changed `composer/installers` from `v2.2.0` to `v2.3.0`.
	Release notes: https://github.com/composer/installers/releases/tag/v2.3.0
- Changed `woocommerce/action-scheduler` from `3.8.0` to `3.8.1`.
	Release notes: https://github.com/woocommerce/action-scheduler/releases/tag/3.8.1
- Changed `wp-pay-extensions/memberpress` from `v4.7.11` to `v4.8.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-memberpress/releases/tag/v4.8.0
- Changed `wp-pay-extensions/restrict-content-pro` from `v4.5.0` to `v4.6.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/releases/tag/v4.6.0
- Changed `wp-pay/core` from `v4.20.0` to `v4.21.0`.
	Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.21.0

Full set of changes: [`9.10.1...9.11.0`][9.11.0]

[9.11.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.10.1...v9.11.0

### [9.10.1] - 2024-06-19

#### Commits

- Updated “Requires PHP” to PHP 8.1 (due to pronamic/ideal-issuers library). ([e3b34b7](https://github.com/pronamic/wp-pronamic-pay/commit/e3b34b7897174c70779b77735a1f185a48469a00))
- Fixed warning on https://wordpress.org/plugins/pronamic-ideal/. ([0f327df](https://github.com/pronamic/wp-pronamic-pay/commit/0f327df635c0676d93b0257b905558a20b3751d4))

#### Composer

- Added `pronamic/pronamic-pay-admin-reports` `^1.0`.
- Changed `wp-pay-extensions/event-espresso` from `v4.3.0` to `v4.3.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-event-espresso/releases/tag/v4.3.1
- Changed `wp-pay-extensions/woocommerce` from `v4.9.0` to `v4.9.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-woocommerce/releases/tag/v4.9.1
- Changed `wp-pay-gateways/omnikassa-2` from `v4.7.1` to `v4.7.2`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-rabo-smart-pay/releases/tag/v4.7.2
- Changed `wp-pay/core` from `v4.19.0` to `v4.20.0`.
	Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.20.0

Full set of changes: [`9.10.0...9.10.1`][9.10.1]

[9.10.1]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.10.0...v9.10.1

### [9.10.0] - 2024-06-12

#### Removed

- Removed `images` folder.

#### Composer

- Changed `automattic/jetpack-autoloader` from `v3.0.7` to `v3.0.8`.
	Release notes: https://github.com/Automattic/jetpack-autoloader/releases/tag/v3.0.8
- Changed `pronamic/wp-number` from `v1.3.1` to `v1.3.2`.
	Release notes: https://github.com/pronamic/wp-number/releases/tag/v1.3.2
- Changed `wp-pay-extensions/event-espresso` from `v4.2.4` to `v4.3.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-event-espresso/releases/tag/v4.3.0
- Changed `wp-pay-extensions/gravityforms` from `v4.7.0` to `v4.8.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-gravityforms/releases/tag/v4.8.0
- Changed `wp-pay-extensions/woocommerce` from `v4.8.0` to `v4.9.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-woocommerce/releases/tag/v4.9.0
- Changed `wp-pay-gateways/mollie` from `v4.11.0` to `v4.12.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-mollie/releases/tag/v4.12.0
- Changed `wp-pay-gateways/ogone` from `v4.6.0` to `v4.7.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-ingenico/releases/tag/v4.7.0
- Changed `wp-pay/core` from `v4.18.0` to `v4.19.0`.
	Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.19.0

Full set of changes: [`9.9.0...9.10.0`][9.10.0]

[9.10.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.9.0...v9.10.0

### [9.9.0] - 2024-05-27

#### Composer

- Changed `php` from `>=8.0` to `>=8.1`.
- Changed `pronamic/wp-http` from `v1.2.2` to `v1.2.3`.
	Release notes: https://github.com/pronamic/wp-http/releases/tag/v1.2.3
- Changed `pronamic/wp-mollie` from `v1.5.1` to `v1.6.0`.
	Release notes: https://github.com/pronamic/wp-mollie/releases/tag/v1.6.0
- Changed `pronamic/wp-number` from `v1.3.0` to `v1.3.1`.
	Release notes: https://github.com/pronamic/wp-number/releases/tag/v1.3.1
- Changed `woocommerce/action-scheduler` from `3.7.4` to `3.8.0`.
	Release notes: https://github.com/woocommerce/action-scheduler/releases/tag/3.8.0
- Changed `wp-pay-gateways/ems-e-commerce` from `v4.3.5` to `v4.4.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-ems-e-commerce/releases/tag/v4.4.0
- Changed `wp-pay-gateways/mollie` from `v4.10.3` to `v4.11.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-mollie/releases/tag/v4.11.0
- Changed `wp-pay-gateways/omnikassa-2` from `v4.6.0` to `v4.7.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-rabo-smart-pay/releases/tag/v4.7.1
- Changed `wp-pay/core` from `v4.17.0` to `v4.18.0`.
	Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.18.0

Full set of changes: [`9.8.1...9.9.0`][9.9.0]

[9.9.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.8.1...v9.9.0

### [9.8.1] - 2024-05-15

#### Commits

- Removed DigiWallet and TargetPay. ([684ff99](https://github.com/pronamic/wp-pronamic-pay/commit/684ff993d6ae62fa98234f320d99e04603895994))
- Use `$wpdb->prefix` for table names in uninstall (#375). ([51048f3](https://github.com/pronamic/wp-pronamic-pay/commit/51048f3aea11a927b07e1d67e0559c4536665e65))
- Removed the s2Member screenshot. ([35b9fc9](https://github.com/pronamic/wp-pronamic-pay/commit/35b9fc98ac40998b5f817479bf0106c448557e7c))
- Rename "iDEAL Professional" to "Rabo iDEAL Professional". ([3f49d35](https://github.com/pronamic/wp-pronamic-pay/commit/3f49d357d396ac063037bdc7ba05f4512d816a5c))
- Rename "OmniKassa 2.0" to "Rabo Smart Pay". ([4ee5c3c](https://github.com/pronamic/wp-pronamic-pay/commit/4ee5c3cb454845ec22ef1ef8f94d61bb55ce12c1))

#### Composer

- Removed `wp-pay-gateways/digiwallet` `^3.3`.
- Changed `automattic/jetpack-autoloader` from `v3.0.4` to `v3.0.7`.
	Release notes: https://github.com/Automattic/jetpack-autoloader/releases/tag/v3.0.7
- Changed `pronamic/pronamic-wp-updater` from `v1.0.1` to `v1.0.2`.
	Release notes: https://github.com/pronamic/pronamic-wp-updater/releases/tag/v1.0.2
- Changed `woocommerce/action-scheduler` from `3.7.3` to `3.7.4`.
	Release notes: https://github.com/woocommerce/action-scheduler/releases/tag/3.7.4
- Changed `wp-pay-extensions/gravityforms` from `v4.6.1` to `v4.7.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-gravityforms/releases/tag/v4.7.0
- Changed `wp-pay-extensions/restrict-content-pro` from `v4.4.4` to `v4.5.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/releases/tag/v4.5.0
- Changed `wp-pay-gateways/adyen` from `v4.5.0` to `v4.5.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-adyen/releases/tag/v4.5.1
- Changed `wp-pay-gateways/mollie` from `v4.10.0` to `v4.10.3`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-mollie/releases/tag/v4.10.3
- Changed `wp-pay/core` from `v4.16.0` to `v4.17.0`.
	Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.17.0

Full set of changes: [`9.8.0...9.8.1`][9.8.1]

[9.8.1]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.8.0...v9.8.1

### [9.8.0] - 2024-03-27

#### Added

- Core - Added support for the more general card payment method.
- WooCommerce - Added gateway icon display setting, administrators can now choose a standard icon, a custom icon or no icon.
- MultiSafepay - Added `<plugin>` information to direct transaction request message.
- Rabo Smart Pay - Added `X-Api-User-Agent` header.

#### Changed

- Core - Improved home URL changes detector.
- Core - Improved view of redirection and subscription pages on mobile.

#### Fixed

- WooCommerce Subscriptions - Fixed Pronamic Pay subscription meta box visibility.

#### Composer

- Changed `automattic/jetpack-autoloader` from `v3.0.2` to `v3.0.4`.
	Release notes: https://github.com/Automattic/jetpack-autoloader/releases/tag/v3.0.4
- Changed `pronamic/wp-gravityforms-nl` from `v3.0.7` to `v3.0.9`.
	Release notes: https://github.com/pronamic/wp-gravityforms-nl/releases/tag/v3.0.9
- Changed `pronamic/wp-pronamic-pay-forms` from `v1.1.1` to `v1.1.2`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-forms/releases/tag/v1.1.2
- Changed `woocommerce/action-scheduler` from `3.7.2` to `3.7.3`.
	Release notes: https://github.com/woocommerce/action-scheduler/releases/tag/3.7.3
- Changed `wp-pay-extensions/contact-form-7` from `v3.5.0` to `v3.5.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-contact-form-7/releases/tag/v3.5.1
- Changed `wp-pay-extensions/easy-digital-downloads` from `v4.3.4` to `v4.3.5`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-easy-digital-downloads/releases/tag/v4.3.5
- Changed `wp-pay-extensions/event-espresso` from `v4.2.3` to `v4.2.4`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-event-espresso/releases/tag/v4.2.4
- Changed `wp-pay-extensions/gravityforms` from `v4.6.0` to `v4.6.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-gravityforms/releases/tag/v4.6.1
- Changed `wp-pay-extensions/ninjaforms` from `v3.3.1` to `v3.3.2`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-ninjaforms/releases/tag/v3.3.2
- Changed `wp-pay-extensions/woocommerce` from `v4.7.1` to `v4.8.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-woocommerce/releases/tag/v4.8.0
- Changed `wp-pay-gateways/adyen` from `v4.5.0` to `v4.5.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-adyen/releases/tag/v4.5.0
- Changed `wp-pay-gateways/buckaroo` from `v4.3.3` to `v4.3.4`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-buckaroo/releases/tag/v4.3.4
- Changed `wp-pay-gateways/icepay` from `v4.3.6` to `v4.3.7`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-icepay/releases/tag/v4.3.7
- Changed `wp-pay-gateways/ideal-basic` from `v4.3.5` to `v4.3.6`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-ideal-basic/releases/tag/v4.3.6
- Changed `wp-pay-gateways/mollie` from `v4.9.2` to `v4.10.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-mollie/releases/tag/v4.10.0
- Changed `wp-pay-gateways/multisafepay` from `v4.3.4` to `v4.4.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-multisafepay/releases/tag/v4.4.0
- Changed `wp-pay-gateways/omnikassa-2` from `v4.5.4` to `v4.6.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-rabo-smart-pay/releases/tag/v4.6.0
- Changed `wp-pay/core` from `v4.15.1` to `v4.16.0`.
	Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.16.0
- Changed `wp-pay/fundraising` from `v3.2.4` to `v3.2.5`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-fundraising/releases/tag/v3.2.5

Full set of changes: [`9.7.1...9.8.0`][9.8.0]

[9.8.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.7.1...v9.8.0

### [9.7.1] - 2024-03-14

#### Added

- Added support for TWINT payment method with Mollie. ([e4b482b](https://github.com/pronamic/wp-pronamic-pay-mollie/commit/e4b482b304c1157e7acd886e0815734e86733c39))

#### Fixed

- Fixed setting Restrict Content Pro refunded payment status on refunds and chargebacks ([#14](https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/issues/14)). ([09a28d8](https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/commit/09a28d8304a477fdd4a0eb8cf43481dc62bce764))
- Fixed updating RCP membership status on subscription status update ([#13](https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/issues/13)). ([7fe6938](https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/commit/7fe693819524ac32a81daa5a40280f92b0accb39))

#### Composer

- Changed `automattic/jetpack-autoloader` from `v2.12.0` to `v3.0.2`.
	Release notes: https://github.com/Automattic/jetpack-autoloader/releases/tag/v3.0.2
- Changed `pronamic/pronamic-wp-updater` from `v1.0.0` to `v1.0.1`.
	Release notes: https://github.com/pronamic/pronamic-wp-updater/releases/tag/v1.0.1
- Changed `pronamic/wp-mollie` from `v1.5.0` to `v1.5.1`.
	Release notes: https://github.com/pronamic/wp-mollie/releases/tag/v1.5.1
- Changed `woocommerce/action-scheduler` from `3.7.1` to `3.7.2`.
	Release notes: https://github.com/woocommerce/action-scheduler/releases/tag/3.7.2
- Changed `wp-pay-extensions/ninjaforms` from `v3.3.0` to `v3.3.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-ninjaforms/releases/tag/v3.3.1
- Changed `wp-pay-extensions/restrict-content-pro` from `v4.4.2` to `v4.4.4`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/releases/tag/v4.4.4
- Changed `wp-pay-gateways/adyen` from `v4.4.8` to `v4.5.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-adyen/releases/tag/v4.5.0
- Changed `wp-pay-gateways/mollie` from `v4.9.0` to `v4.9.2`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-mollie/releases/tag/v4.9.2
- Changed `wp-pay-gateways/omnikassa-2` from `v4.5.3` to `v4.5.4`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-rabo-smart-pay/releases/tag/v4.5.4
- Changed `wp-pay/core` from `v4.15.0` to `v4.15.1`.
	Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.15.1
- Changed `wp-pay/fundraising` from `v3.2.3` to `v3.2.4`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-fundraising/releases/tag/v3.2.4

Full set of changes: [`9.7.0...9.7.1`][9.7.1]

[9.7.1]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.7.0...v9.7.1

### [9.7.0] - 2024-02-08

#### Added

- Mollie → Added support for card token. [2941dee](https://github.com/pronamic/wp-mollie/commit/2941dee85b0c7ad2f510c9c1a34ceca1faa91585)
- Mollie/WooCommerce → Added support for Mollie card field/component in WooCommerce legacy checkout. [#40](https://github.com/pronamic/wp-pronamic-pay-mollie/pull/40)

#### Changed

- Contact Form 7 → Improved the support for Contact Form 7 checkbox fields used for the amount to be paid (`pronamic_pay_amount` tag option), multiple checked options/amounts are now added up. ([ba1322a](https://github.com/pronamic/wp-pronamic-pay-contact-form-7/commit/ba1322afb5d859f21281827a263dc94ed0dae350))
- Gravity Forms → Optimize performance by reusing instances of `PayFeed` from memory. ([fa89eab](https://github.com/pronamic/wp-pronamic-pay-gravityforms/commit/fa89eaba746000d5c432b480f1b4f0b4b8e07994))
- Mollie → The HTTP timeout option is increased when connecting to Mollie via WP-Cron, WP-CLI or the Action Scheduler library. [pronamic/wp-pay-core#170](https://github.com/pronamic/wp-pay-core/issues/170)

#### Fixed

- Gravity Forms → Fixed deleting feeds through `PaymentAddOn::delete_feeds()`. ([89f88b7](https://github.com/pronamic/wp-pronamic-pay-gravityforms/commit/89f88b7ea1b27af52418bf34a04b5c31690f5ff3))
- Mollie → Fixed `wp_register_script` and `wp_register_style` are called incorrectly https://github.com/pronamic/wp-pronamic-pay-mollie/issues/42. ([41bfb35](https://github.com/pronamic/wp-pronamic-pay-mollie/commit/41bfb35d058cb50012d2141d111c084f24ec1e3c))
- WooCommerce → Fixed "Fatal error: Uncaught Error: Call to undefined function wc_get_order()" in source text if WooCommerce is not active. ([c4ccf37](https://github.com/pronamic/wp-pronamic-pay-woocommerce/commit/c4ccf3729ea994df23737181c5771abcaf8cd6c6))

#### Removed

- Worldline (formerly Ingenico/Ogone) → Removed `DirectLink` integration. ([51047d6](https://github.com/pronamic/wp-pronamic-pay-ingenico/commit/51047d6c9c73b5b9d63ecd151fa6fff169e39638))

#### Composer

- Changed `automattic/jetpack-autoloader` from `v2.12.0` to `v2.12.0`.
	Release notes: https://github.com/Automattic/jetpack-autoloader/releases/tag/v2.12.0
- Changed `pronamic/wp-mollie` from `v1.4.0` to `v1.5.0`.
	Release notes: https://github.com/pronamic/wp-mollie/releases/tag/v1.5.0
- Changed `woocommerce/action-scheduler` from `3.7.1` to `3.7.1`.
	Release notes: https://github.com/woocommerce/action-scheduler/releases/tag/3.7.1
- Changed `wp-pay-extensions/contact-form-7` from `v3.4.0` to `v3.5.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-contact-form-7/releases/tag/v3.5.0
- Changed `wp-pay-extensions/gravityforms` from `v4.5.8` to `v4.6.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-gravityforms/releases/tag/v4.6.0
- Changed `wp-pay-extensions/ninjaforms` from `v3.2.4` to `v3.3.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-ninjaforms/releases/tag/v3.3.0
- Changed `wp-pay-extensions/restrict-content-pro` from `v4.4.1` to `v4.4.2`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/releases/tag/v4.4.2
- Changed `wp-pay-extensions/woocommerce` from `v4.7.0` to `v4.7.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-woocommerce/releases/tag/v4.7.1
- Changed `wp-pay-gateways/mollie` from `v4.8.1` to `v4.9.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-mollie/releases/tag/v4.9.0
- Changed `wp-pay-gateways/ogone` from `v4.6.0` to `v4.6.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-ingenico/releases/tag/v4.6.0
- Changed `wp-pay/core` from `v4.14.3` to `v4.15.0`.
	Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.15.0

Full set of changes: [`9.6.4...9.7.0`][9.7.0]

[9.7.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.6.4...v9.7.0

### [9.6.4] - 2023-12-18

#### Removed

- Removed 'Ingenico - DirectLink' integration (pronamic/wp-pronamic-pay-ingenico/15). ([5322ba9](https://github.com/pronamic/wp-pronamic-pay/commit/5322ba9862e7af3196b8b2dda26723b953933c34))

#### Composer

- Changed `woocommerce/action-scheduler` from `3.6.4` to `3.7.1`.
	Release notes: https://github.com/woocommerce/action-scheduler/releases/tag/3.7.1
- Changed `wp-pay-extensions/contact-form-7` from `v3.3.2` to `v3.4.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-contact-form-7/releases/tag/v3.4.0
- Changed `wp-pay-extensions/formidable-forms` from `v4.4.1` to `v4.4.2`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-formidable-forms/releases/tag/v4.4.2
- Changed `wp-pay-extensions/memberpress` from `v4.7.10` to `v4.7.11`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-memberpress/releases/tag/v4.7.11
- Changed `wp-pay-extensions/woocommerce` from `v4.6.3` to `v4.7.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-woocommerce/releases/tag/v4.7.0
- Changed `wp-pay-gateways/ogone` from `v4.5.4` to `v4.6.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-ingenico/releases/tag/v4.6.0
- Changed `wp-pay-gateways/omnikassa-2` from `v4.5.2` to `v4.5.3`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-omnikassa-2/releases/tag/v4.5.3
- Changed `wp-pay/core` from `v4.14.2` to `v4.14.3`.
	Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.14.3

Full set of changes: [`9.6.3...9.6.4`][9.6.4]

[9.6.4]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.6.3...v9.6.4

### [9.6.3] - 2023-11-15

#### Fixed

- Fixed fatal error in Formidable Forms bank select field.

#### Commits

- WooCommerce tested up to 8.2.2. ([c7bb73c](https://github.com/pronamic/wp-pronamic-pay/commit/c7bb73c30cbf3eb24d700e70b27ca7e8fac6f570))
- Formidable Forms tested up to 6.5.4. ([cdcd068](https://github.com/pronamic/wp-pronamic-pay/commit/cdcd068623c9befe91eb26d12cbb838f29cdf92d))
- WordPress tested up to 6.4. ([78ba625](https://github.com/pronamic/wp-pronamic-pay/commit/78ba625833028741c1d15f2500187a8dc9fa9d25))

#### Composer

- Changed `wp-pay-extensions/formidable-forms` from `v4.4.0` to `v4.4.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-formidable-forms/releases/tag/v4.4.1

Full set of changes: [`9.6.2...9.6.3`][9.6.3]

[9.6.3]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.6.2...v9.6.3

### [9.6.2] - 2023-11-09

#### Fixed

- Fixed setting Mollie sequence type. ([163](https://github.com/pronamic/wp-pay-core/issues/163))

#### Commits

- Updated libraries. ([9175eba](https://github.com/pronamic/wp-pronamic-pay/commit/9175eba920555d62295bcd2f5ef1a265d6cba4a6))

#### Composer

- Changed `wp-pay/core` from `v4.14.1` to `v4.14.2`.
	Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.14.2

Full set of changes: [`9.6.1...9.6.2`][9.6.2]

[9.6.2]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.6.1...v9.6.2

### [9.6.1] - 2023-11-08

#### Composer

- Changed `wp-pay-gateways/omnikassa-2` from `v4.5.1` to `v4.5.2`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-omnikassa-2/releases/tag/v4.5.2

Full set of changes: [`9.6.0...9.6.1`][9.6.1]

[9.6.1]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.6.0...v9.6.1

### [9.6.0] - 2023-11-06

#### Changed

- Use https://github.com/pronamic/pronamic-wp-updater. ([c21646b](https://github.com/pronamic/wp-pronamic-pay/commit/c21646b187681672963a55ff2767cea4bda7bd4d))
- Use WordPress file data header notation for version, core now uses `get_file_data` to retrieve version. ([1982c9e](https://github.com/pronamic/wp-pronamic-pay/commit/1982c9e1c3908336c5a0a20b205201c1acdaa859))
- Bump to PHP 8. ([1384639](https://github.com/pronamic/wp-pronamic-pay/commit/1384639ef4514672574fc83051924a90476ae841))

#### Removed

- Removed Payvision, deprecated. ([979deeb](https://github.com/pronamic/wp-pronamic-pay/commit/979deebebd7ad1e30490c1eba56762c96a104932))
- Removed `global $pronamic_ideal`, no longer used. ([561edb2](https://github.com/pronamic/wp-pronamic-pay/commit/561edb252335f732790a0caaeb1f256057b3d5af))
- Removed expired certificates. ([03c37db](https://github.com/pronamic/wp-pronamic-pay/commit/03c37db833fc8445a8656d6de0eafc64628b518c))
- Removed redirect message view, is now part of core. ([f57abce](https://github.com/pronamic/wp-pronamic-pay/commit/f57abce7c6a4e77764df5041d2b60127df42207d))
- Removed exception view, is now part of core. ([36b9fc2](https://github.com/pronamic/wp-pronamic-pay/commit/36b9fc2dbbbe9a3f924a1088cae6fe8b288f2aca))
- Removed error view, is now part of core library. ([0c2a471](https://github.com/pronamic/wp-pronamic-pay/commit/0c2a471f1bc837c1780ecad22660b5e7a1b70183))

#### Composer

- Added `pronamic/pronamic-wp-updater` `^1.0`.
- Changed `php` from `>=7.4` to `>=8.0`.
- Changed `automattic/jetpack-autoloader` from `v2.11.22` to `v2.12.0`.
	Release notes: https://github.com/Automattic/jetpack-autoloader/releases/tag/v2.12.0
- Changed `pronamic/wp-datetime` from `v2.1.4` to `v2.1.7`.
	Release notes: https://github.com/pronamic/wp-datetime/releases/tag/v2.1.7
- Changed `pronamic/wp-gravityforms-nl` from `v3.0.6` to `v3.0.7`.
	Release notes: https://github.com/pronamic/wp-gravityforms-nl/releases/tag/v3.0.7
- Changed `pronamic/wp-html` from `v2.1.3` to `v2.2.1`.
	Release notes: https://github.com/pronamic/wp-html/releases/tag/v2.2.1
- Changed `pronamic/wp-mollie` from `v1.2.3` to `v1.4.0`.
	Release notes: https://github.com/pronamic/wp-mollie/releases/tag/v1.4.0
- Changed `pronamic/wp-money` from `v2.4.1` to `v2.4.3`.
	Release notes: https://github.com/pronamic/wp-money/releases/tag/v2.4.3
- Changed `pronamic/wp-pronamic-pay-forms` from `v1.1.0` to `v1.1.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-forms/releases/tag/v1.1.1
- Changed `woocommerce/action-scheduler` from `3.6.2` to `3.6.4`.
	Release notes: https://github.com/woocommerce/action-scheduler/releases/tag/3.6.4
- Changed `wp-pay-extensions/contact-form-7` from `v3.3.0` to `v3.3.2`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-contact-form-7/releases/tag/v3.3.2
- Changed `wp-pay-extensions/formidable-forms` from `v4.4.0` to `v4.4.0`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-formidable-forms/releases/tag/v4.4.0
- Changed `wp-pay-extensions/gravityforms` from `v4.5.6` to `v4.5.8`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-gravityforms/releases/tag/v4.5.8
- Changed `wp-pay-extensions/ninjaforms` from `v3.2.3` to `v3.2.4`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-ninjaforms/releases/tag/v3.2.4
- Changed `wp-pay-extensions/restrict-content-pro` from `v4.4.0` to `v4.4.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-restrict-content-pro/releases/tag/v4.4.1
- Changed `wp-pay-extensions/woocommerce` from `v4.5.9` to `v4.6.3`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-woocommerce/releases/tag/v4.6.3
- Changed `wp-pay-gateways/adyen` from `v4.4.6` to `v4.4.8`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-adyen/releases/tag/v4.4.8
- Changed `wp-pay-gateways/ems-e-commerce` from `v4.3.4` to `v4.3.5`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-ems-e-commerce/releases/tag/v4.3.5
- Changed `wp-pay-gateways/icepay` from `v4.3.5` to `v4.3.6`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-icepay/releases/tag/v4.3.6
- Changed `wp-pay-gateways/ideal-advanced-v3` from `v4.3.6` to `v4.3.7`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-ideal-advanced-v3/releases/tag/v4.3.7
- Changed `wp-pay-gateways/mollie` from `v4.7.11` to `v4.8.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-mollie/releases/tag/v4.8.1
- Changed `wp-pay-gateways/multisafepay` from `v4.3.3` to `v4.3.4`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-multisafepay/releases/tag/v4.3.4
- Changed `wp-pay-gateways/ogone` from `v4.5.3` to `v4.5.4`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-ingenico/releases/tag/v4.5.4
- Changed `wp-pay-gateways/omnikassa-2` from `v4.4.5` to `v4.5.1`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-omnikassa-2/releases/tag/v4.5.1
- Changed `wp-pay-gateways/pay-nl` from `v4.5.5` to `v4.5.6`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-pay-nl/releases/tag/v4.5.6
- Changed `wp-pay-gateways/paypal` from `v2.3.5` to `v2.3.6`.
	Release notes: https://github.com/pronamic/wp-pronamic-pay-paypal/releases/tag/v2.3.6
- Changed `wp-pay/core` from `v4.12.0` to `v4.14.1`.
	Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.14.1

Full set of changes: [`9.5.0...9.6.0`][9.6.0]

[9.6.0]: https://github.com/pronamic/wp-pronamic-pay/compare/v9.5.0...v9.6.0

<!-- End changelog -->

[See changelog for all versions.](https://github.com/pronamic/wp-pronamic-pay/blob/main/CHANGELOG.md)

== Links ==

*	[Pronamic](https://www.pronamic.eu/)
*	[Remco Tolsma](https://www.remcotolsma.nl/)
