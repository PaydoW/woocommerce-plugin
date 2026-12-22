=== PayDo Official ===
Tags: credit cards, payment methods, paydo, payment gateway
Version: 2.5.4
Stable tag: 2.5.4
Requires at least: 6.3
Tested up to: 7.1.3
Requires PHP: 7.4
WC requires at least: 8.3
WC tested up to: 11.2.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add the ability to accept payments in WooCommerce via Paydo.com.

== Description ==

PayDo: Online payment processing service ➦ Accept payments online by 150+ methods from 170+ countries.
Payments gateway for Growing Your Business in New Locations and fast online payments.

What this module does for you:

* Free and quick setup
* Access 150+ local payment solutions with 1 easy integration.
* Highest security standards and anti-fraud technology

== Installation ==

1. Download the installable plugin ZIP from [GitHub Releases](https://github.com/PaydoW/woocommerce-plugin/releases).
2. In WordPress, go to **Plugins → Add New → Upload Plugin**, select the ZIP, and click **Install Now**.
3. Activate the plugin and open **WooCommerce → Settings → Payments → PayDo**.

== Configure PayDo and WooCommerce ==

1. In your PayDo merchant account, open the project for this store under **Projects → Projects List → Details**. Copy its **Public Key** and **Secret Key**.
2. In the same PayDo project, set the payment notification (IPN) callback URL to the following, replacing example.com with your WordPress site address. The URL must be reachable by PayDo over HTTPS.

   https://example.com/?wc-api=wc_paydo&paydo=result

3. In the WooCommerce PayDo settings, enter the keys in **Public Key** and **Secret Key**, select **Enable PayDo**, and save.

The plugin supplies the browser return URLs when it creates an invoice. The IPN callback is where PayDo sends server-to-server payment notifications.

== Choose where customers select a payment method ==

* **On the PayDo payment page.** Leave **Payment methods selection** off. PayDo presents the methods available for the payment on its hosted page.
* **In WooCommerce checkout.** In your PayDo account, create a JWT under **Settings → JWT Tokens**. Enter the **Project ID** for the same project and paste the JWT into **JWT Token**. Enable **Payment methods selection** and save. Click **Sync from PayDo**, select the methods under **Enabled PayDo methods**, then save again.

Sync imports enabled methods returned by the PayDo API for the configured project. If a method appears in the PayDo account but is missing in WooCommerce after sync, verify that the Project ID matches and that the API returns the method as enabled. If the method appears in WooCommerce but is missing from checkout, check that its checkbox is selected and saved. See [PayDo payment method availability](https://docs.paydo.com/merchant-account-new/payment-method-api/get-available-payment-methods).

== Verify the setup ==

Place a test order using your store's checkout. Confirm that PayDo opens, that the browser returns to the store, and that WooCommerce updates the order after PayDo confirms the payment. If the order stays pending, check the project callback URL and review the PayDo entries under **WooCommerce → Status → Logs**. Enable **Debug logging** in the PayDo settings while investigating.

== Support ==

* [Open a GitHub issue](https://github.com/PaydoW/woocommerce-plugin/issues)
* [PayDo documentation](https://docs.paydo.com/)
* [Contact PayDo support](https://paydo.com/en/contact-us/)

Include the plugin, WordPress, and WooCommerce versions, the expected behavior, and relevant error messages. Remove secret keys, JWTs, order keys, return tokens, and customer data from screenshots and logs before sharing them.

== Changelog ==

= 1.0.0 = (March 2, 2020)
* Initialization

= 2.0.0 = (March 13, 2025)
* Added: WordPress 6.7.x Compatibility
* Added: WooCommerce 9.7.x Compatibility
* Added: Support for High-Performance Order Storage (HPOS)
* Added: Support for WooCommerce Checkout Blocks (Gutenberg)
* Added: Failed Order page
* Improved: General plugin performance and stability
* Fixed: Error stating "No payment methods available"
* Fixed: Bug related to reordering

= 2.1.0 = (August 4, 2025)
* Added: WordPress 6.8.x Compatibility
* Added: WooCommerce 10.x.x Compatibility
* Fixed: Improved behavior when navigating back from the payment page — users are now correctly redirected to the WooCommerce checkout instead of encountering a broken or expired order page.

= 2.2.0 = (February 2, 2026)

* Added: Ability to sync available payment methods directly from PayDo API
* Added: Manual selection of enabled PayDo payment methods in WooCommerce settings
* Added: Display of selected PayDo payment methods on Classic Checkout (radio list)
* Added: Display of selected PayDo payment methods on Checkout Blocks (Gutenberg)
* Added: Support for passing selected PayDo payment method to the invoice creation API
* Added: WordPress 6.9.x Compatibility
* Improved: Admin UI for payment methods selection (searchable checkbox list)
* Improved: Reuse of existing WooCommerce gateway instance in Blocks integration
* Improved: Better validation when payment method selection is enabled
* Fixed: Issue where payment methods were not displayed on the checkout page
* Fixed: Inconsistent behavior between Classic Checkout and Checkout Blocks

= 2.3.0 = (February 13, 2026)

* Added: Server-side transaction confirmation via PayDo check-transaction-status (txid polling)
* Added: Automatic verification of payment status before marking WooCommerce orders as paid
* Added: Protection against invoiceId mismatch in IPN (prevents order poisoning)
* Added: Protection against txid mismatch in IPN (prevents unauthorized status changes)
* Improved: Success and fail redirects no longer trust GET parameters (no-trust redirect handling)
* Improved: Orders are only marked as paid after confirmation from PayDo API
* Improved: Secure handling of IPN V2 requests
* Improved: Receipt page logic to prevent duplicate payments and expired invoice reuse
* Fixed: Issue where users could be redirected back to an already processed or expired invoice
* Fixed: Potential vulnerability allowing status manipulation without API verification

= 2.4.0 = (April 6, 2026)

* Added: Stronger IPN-to-order binding using invoice ID, WooCommerce order ID, transaction state, and PayDo transaction identifier
* Added: Server-side validation that PayDo transaction identifier matches the txid received in IPN
* Improved: txid is now stored only after successful payment confirmation, preventing first-write-wins order poisoning
* Improved: Payment confirmation flow now requires successful verification through PayDo check-transaction-status before storing txid or completing the order
* Improved: IPN processing now returns explicit final states (PAID / FAILED / WAIT / CHECK_FAILED) for safer handling
* Fixed: Sensitive WooCommerce tokens are no longer sent to PayDo in callback URLs
* Fixed: Removed leakage of order_key from resultUrl
* Fixed: Removed leakage of WordPress nonce from failPath
* Fixed: Callback URLs now use safe site-based endpoints with non-sensitive parameters only
* Security: Reduced risk of forged IPN requests being used to attach arbitrary transaction IDs to WooCommerce orders
* Security: Reduced exposure of private WooCommerce authentication data in third-party API requests and browser redirects

= 2.5.0 = (April 7, 2026)

* Added: Verification of invoice data via PayDo Get Invoice endpoint
* Added: Validation of invoice amount against WooCommerce order total
* Added: Validation of invoice currency against WooCommerce order currency
* Improved: Payment confirmation now additionally checks invoice data before marking order as paid

= 2.5.1 = (August 4, 2026)

* Added: Delayed server-side payment verification retries when PayDo initially reports a pending transaction
* Added: Diagnostic logging with plugin version and verification scheduling state
* Improved: Debug logging is disabled by default and can be enabled explicitly in gateway settings
* Improved: Transaction identifier validation now uses transactionIdentifier returned by PayDo API
* Improved: Paid invoices can confirm an order when internet acquiring keeps check-transaction-status pending
* Added: Strict transactionIdentifier matching between IPN, transaction status, and invoice responses
* Fixed: Orders remaining pending when PayDo updates the transaction shortly after the IPN callback
* Fixed: Broken PayDo logo caused by treating the PNG asset as a text file
* Security: Invoice ID, transaction ID, order ID, amount, and currency must all match before payment completion

= 2.5.2 = (October 8, 2026)

* Improved: Migrated invoice, payment-method, transaction-status, and invoice-verification requests to PayDo API v3
* Improved: Invoice creation reads the v3 identifier from the JSON response while retaining legacy header compatibility
* Improved: Payment methods, including Cards International, are synchronized dynamically without hardcoded method identifiers
* Fixed: Removed the outer highlight border and nested radio focus outline around PayDo in WooCommerce Checkout Blocks
* Security: Failed or rejected IPN states are independently verified against PayDo transaction and invoice APIs before changing the order status

= 2.5.3 =
* Security: Added verification for payment return requests.

= 2.5.4 =
* Updated the installation and merchant setup documentation.
