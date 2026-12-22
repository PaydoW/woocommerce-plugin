WooCommerce PayDo Payment Gateway
=====================

## Brief Description

Add the ability to accept payments in WooCommerce via Paydo.com.

## Requirements

- PHP 7.4+
- WordPress 6.3+
- WooCommerce 8.3+


## Installation

1. Download the installable plugin ZIP from [GitHub Releases](https://github.com/PaydoW/woocommerce-plugin/releases).
2. In WordPress, go to **Plugins → Add New → Upload Plugin**, select the ZIP, and click **Install Now**.
3. Activate the plugin and open **WooCommerce → Settings → Payments → PayDo**.

## Configure PayDo and WooCommerce

1. In your PayDo merchant account, open the project for this store under **Projects → Projects List → Details**. Copy its **Public Key** and **Secret Key**.
2. In the same PayDo project, set the payment notification (IPN) callback URL to the following, replacing `example.com` with your WordPress site address. The URL must be reachable by PayDo over HTTPS.

   ```text
   https://example.com/?wc-api=wc_paydo&paydo=result
   ```

3. In the WooCommerce PayDo settings, enter the keys in **Public Key** and **Secret Key**, select **Enable PayDo**, and save.

The plugin supplies the browser return URLs when it creates an invoice. The IPN callback is where PayDo sends server-to-server payment notifications.

## Choose where customers select a payment method

- **On the PayDo payment page.** Leave **Payment methods selection** off. PayDo presents the methods available for the payment on its hosted page.
- **In WooCommerce checkout.** In your PayDo account, create a JWT under **Settings → JWT Tokens**. Enter the **Project ID** for the same project and paste the JWT into **JWT Token**. Enable **Payment methods selection** and save. Click **Sync from PayDo**, select the methods under **Enabled PayDo methods**, then save again.

Sync imports enabled methods returned by the PayDo API for the configured project. If a method appears in the PayDo account but is missing in WooCommerce after sync, verify that the Project ID matches and that the API returns the method as enabled. If the method appears in WooCommerce but is missing from checkout, check that its checkbox is selected and saved. See [PayDo payment method availability](https://docs.paydo.com/merchant-account-new/payment-method-api/get-available-payment-methods).

## Verify the setup

Place a test order using your store's checkout. Confirm that PayDo opens, that the browser returns to the store, and that WooCommerce updates the order after PayDo confirms the payment. If the order stays pending, check the project callback URL and review the PayDo entries under **WooCommerce → Status → Logs**. Enable **Debug logging** in the PayDo settings while investigating.

## Support

- [Open a GitHub issue](https://github.com/PaydoW/woocommerce-plugin/issues)
- [PayDo documentation](https://docs.paydo.com/)
- [Contact PayDo support](https://paydo.com/en/contact-us/)

Include the plugin, WordPress, and WooCommerce versions, the expected behavior, and relevant error messages. Remove secret keys, JWTs, order keys, return tokens, and customer data from screenshots and logs before sharing them.

## Contribute

Would you like to help with this project?  Great!  You don't have to be a developer, either.
If you've found a bug or have an idea for an improvement, please open an
[issue](https://github.com/PaydoW/woocommerce-plugin/issues) and tell us about it.

If you *are* a developer wanting contribute an enhancement, bugfix or other patch to this project,
please fork this repository and submit a pull request detailing your changes.  We review all PRs!

## License

Please refer to the 
[LICENSE](LICENSE)
file that came with this project.
