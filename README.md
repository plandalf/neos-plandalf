# Plandalf for Neos

Place a Buy button, inline Checkout or Deadline timer on a Neos page. Sellers need a Plandalf account. Free for your first $2k in sales.

Setup guide with screenshots: https://plandalf.com/docs/websites/neos

## Install

For Neos 9.2 sites using Neos.Neos:Page, extract the [1.0.0 release ZIP](https://github.com/plandalf/neos-plandalf/releases/download/v1.0.0/neos-plandalf-1.0.0.zip) into DistributionPackages/Plandalf.Neos. In the Neos base distribution run the following from the project root.

    composer config repositories.plandalf '{"type":"path","url":"DistributionPackages/Plandalf.Neos","options":{"versions":{"plandalf/neos-plandalf":"1.0.0"}}}'
    composer require plandalf/neos-plandalf:1.0.0
    ./flow flow:cache:flush

After publication on Packagist you can omit extraction and the path repository. Set your shop's own host for Deadline timers in Configuration/Settings.yaml. The defaults are

    Plandalf:
      Neos:
        host: admin.plandalf.dev
        mode: live
        loadOnEveryPage: false

Add your site's address in Plandalf under Settings > Advanced > Test domains and connect a Stripe test account. Without both the checkout is live even when you choose Test.

## If the Plandalf group is missing

Some sites only let listed elements into a content area, and the Neos demo site is one of them. Give the three elements the type your site allows there, in your project's Configuration/NodeTypes.yaml. On the demo site that is

    'Plandalf.Neos:BuyButton':
      superTypes:
        'Neos.Demo:Constraint.Content.Main': true
    'Plandalf.Neos:InlineCheckout':
      superTypes:
        'Neos.Demo:Constraint.Content.Main': true
    'Plandalf.Neos:DeadlineTimer':
      superTypes:
        'Neos.Demo:Constraint.Content.Main': true

Then run ./flow flow:cache:flush and reload the editor.

## Use

In Create New choose the Plandalf group. Select an element and paste a Checkout link or slug, or enter a Timer slug in the inspector. Links use the final path segment. Choose display options and publish. Edit and preview modes show placeholders. Invalid identifiers hide the element from visitors. Check the destination yourself.

The visitor's browser loads https://HOST/js/plandalf-sdk.js asynchronously once on pages containing elements or everywhere if enabled. The package makes no server calls to Plandalf and uses no API key. For custom policies see https://plandalf.com/docs/help/troubleshooting#csp.

Remove elements and publish before running composer remove plandalf/neos-plandalf. Remove the extracted directory and path repository, then flush caches.

GPL-3.0-or-later. Checked in Chrome on 23 December 2026 with Neos 9.2.2, PHP 8.4.19 and MariaDB 11.4: adding, editing and publishing all three elements on the Neos demo site, then the published pages at 1280 and 390 pixels wide. No test payment was made.
