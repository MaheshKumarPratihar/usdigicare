# US Digi Care PHP website

This project includes the English homepage, About US Digi Care, computer, server and network maintenance pages, IT infrastructure inventory, Microsoft 365, Microsoft Azure and six policy pages. They run with PHP 8.1 or later. No Node, Composer, database or build step is required.

## Local preview

Open a terminal in this directory and run

```sh
php -S 127.0.0.1:8123 -t public
```

Open the [homepage](http://127.0.0.1:8123/), [About us](http://127.0.0.1:8123/en/about-us), [computer maintenance](http://127.0.0.1:8123/en/services/it-infrastructure-support/computer-maintenance), [network maintenance](http://127.0.0.1:8123/en/services/it-infrastructure-support/network-maintenance) or [server maintenance](http://127.0.0.1:8123/en/services/it-infrastructure-support/server-maintenance). The homepage is also available at `/en/`. Stop the local server with Ctrl+C.

## Customer reviews and FAQs

The homepage has [customer reviews](http://127.0.0.1:8123/#reviews) and [frequently asked questions](http://127.0.0.1:8123/#faqs). Edit the questions in `app/views/faqs.php`.

The carousel shows three cards on wide screens, two on tablets and one on phones. It advances every 5.5 seconds when more cards are available. The local PHP development server shows a clearly labeled set of fictional examples only on loopback when the approved list is empty. The first approved review replaces the entire demonstration set. On a hosted site with no published reviews, only the submission form appears. To test reduced motion locally, open `/en/?motion=system#reviews` with reduced motion enabled.

Review submissions go to `storage/reviews.jsonl`, outside the public directory. The form does not send email or post submissions publicly. Only copy genuine reviews with explicit publication permission (`"publish":true`) to `storage/published-reviews.jsonl`, one complete JSON record per line. Check for personal information before publishing. Retain the original wording, rating and chosen display name. Remove the corresponding line from the published file to take a review down. Keep both files out of version control and preserve them when updating the site.

## Color preview

[Compare the palettes](http://127.0.0.1:8123/colors.php) from the local server. Choose a palette and use the page menu to compare the quote form, homepage and other pages. The preview loads the working site, so submitting the form creates a local inquiry. The preview toolbar is restricted to loopback requests. Omit `public/colors.php` on a public server.

Gulf Teal is the site default. To change it, edit `PALETTE` in `app/config/site.php`. Choose `gulf` (deep teal and apricot), `classic` (original), `plum` (purple and coral) or `midnight` (midnight blue and lime). The preview alone leaves this setting unchanged.

## Where to make changes

| File | What it controls |
| --- | --- |
| `public/index.php` | Page routes, asset loading and shared layout |
| `app/config/site.php` | Contact details, service links, navigation groups and service cards |
| `app/config/plans.php` | Quote options and maintenance comparison rows |
| `app/views/` | Page content, header, map, service cards, form and footer |
| `app/contact.php` | Validation and enquiry storage |
| `app/Integrations.php` | Advertising and chat across both pages |
| `public/assets/` | Shared and page-specific CSS, JavaScript, local images and fonts |

## Adding advertising or chat

Only edit [app/Integrations.php](app/Integrations.php). Both methods are already called by the shared layout. With the methods empty, the site loads no provider scripts and reserves no empty ad space.

### Advertising

In `advertising()`, put your provider's loader in the head branch and any visible ad code in the before-services branch. An automatic ad provider may need only the head branch. For example, the following method shows a local test banner with no external requests.

```php
public static function advertising(string $slot): void
{
    if ($slot === 'head') {
        // Echo the provider loader here once per page.
    }
    if ($slot === 'before-services') {
        echo '<aside class="wrap"><a href="' . CONTACT . '">Contact us for an offer</a></aside>';
    }
}
```

### Chat

Paste the widget embed in `chat()`. The method runs once before the closing body tag. This example shows how to include a multi-line snippet. Replace the comment with the provider's actual snippet.

```php
public static function chat(): void
{
    echo <<<'HTML'
    <!-- Paste the trusted widget script here. -->
    HTML;
}
```

To connect Help to the widget, define `window.openSiteChat` in the same snippet as a function calling the provider's open command after it loads. Without that function, Help and the floating message button open the contact form. Only use trusted scripts and apply any required consent controls before loading them.

## Enquiries and hosting

The contact buttons lead to the maintenance form. Each plan button opens a quote dialog for the selected plan. Each request includes the service, selected option and optional device or user count. With JavaScript disabled, the link prefills the general form instead. PHP validates the required fields, both checkboxes and a session token, then saves one JSON record per line to `storage/enquiries.jsonl`. Contact and quote forms show a sending indicator while saving, then confirm a response within 24 hours. Without JavaScript, the contact form redirects back to the confirmation after saving. The site does not send mail or forward data externally. Use `storeEnquiry()` to connect another destination.

For hosting, set the domain document root to **public/**. Keep `app/`, `tests/` and `storage/` outside that root. Give the PHP worker private write access to `storage/` and enable PHP sessions. Use HTTPS. Apache can use the included `.htaccess` with mod_rewrite enabled. With Nginx, route missing paths to `/index.php` through your PHP handler.

The company name and Houston address come from `app/config/site.php`. The website has no public phone number or email configured. Services without dedicated pages open the contact form with the service name prefilled. Confirm service details, data handling and artwork permissions before publishing.

## Checks

Run `php tests/check.php` to check menu and card assets, plan data and form validation. This command uses example data in memory and does not create enquiries.

## Assets

[Go IT homepage](https://www.goit.lt/en/) and [computer maintenance](https://www.goit.lt/en/services/it-infrastructure-support/computer-maintenance) supplied the matching visual assets. [ASSETS.md](ASSETS.md) lists the original URLs. Montserrat and Poppins are self-hosted from Fontsource with their licenses in `public/assets/fonts/`.

## Microsoft Azure

[Preview Microsoft Azure](http://127.0.0.1:8123/en/services/cloud-services/microsoft-azure). Review the four proposed services in `app/views/azure-solutions.php` before publishing. The quote form stores the optional user range in `users`. The [Azure pricing calculator](https://azure.microsoft.com/en-us/pricing/calculator/) opens separately and receives no form data. Confirm US Digi Care’s scope and fees separately from any usage estimate.

## IT infrastructure inventory and Microsoft 365

[Preview the inventory page](http://127.0.0.1:8123/en/services/it-infrastructure-support/it-infrastructure-inventory?motion=full). Review the six areas in `app/views/inventory-scope.php` before publishing. The quote form records the approximate number of devices in `devices`.

[Preview Microsoft 365](http://127.0.0.1:8123/en/services/cloud-services/microsoft-365?motion=full). The four options describe Microsoft subscriptions. The quote concerns independent US Digi Care support. Review the services you offer and verify plan details against [Microsoft’s business plans](https://www.microsoft.com/en-us/microsoft-365/business/microsoft-365-plans-and-pricing) and [Apps for business](https://www.microsoft.com/en-us/microsoft-365/business/microsoft-365-apps-for-business) before publishing. Edit `app/views/microsoft365-plans.php` for descriptions. The optional quote count is stored in `users`.

The title line fills once on service pages and About us. On the local PHP development server, service pages and About us show the full title animation by default. Service illustrations and steps also autoplay. Add `?motion=system` to test the browser’s motion preference locally. Hosted pages follow the browser preference by default. Explicit preview settings carry through direct service links.

## Network maintenance

[View the network page with animation](http://127.0.0.1:8123/en/services/it-infrastructure-support/network-maintenance?motion=full). The illustration in `app/views/network-scene.php` shows Wi-Fi signals, switch activity and traffic between devices. Standard covers routers and switches. Professional adds Wi-Fi access points, network cameras and firewalls. Confirm these inclusions in `NETWORK_FEATURES` before launch. The written proposal sets pricing, support hours and response times. Each network quote stores the selected plan and optional device range in the `plan` and `network_devices` fields.

## Server maintenance

[View the server page with animation](http://127.0.0.1:8123/en/services/it-infrastructure-support/server-maintenance?motion=full). The server rack, database and cloud in `app/views/server-scene.php` share the maintenance animation styles. The three server plans are Basic, Extended and Professional. Confirm the proposed inclusions in `SERVER_FEATURES` before launch. The written proposal sets pricing, support hours and response targets. Server quotes use the same local storage as computer inquiries. The server route controls which plans and server counts are valid.

## Maintenance animations

The [computer maintenance page](http://127.0.0.1:8123/en/services/it-infrastructure-support/computer-maintenance) runs a six-second laptop diagnostic and a ten-second sequence across the five service steps. Both illustrations pause offscreen and stay still when following a reduced-motion preference. The [full-motion preview](http://127.0.0.1:8123/en/services/it-infrastructure-support/computer-maintenance?motion=full) plays both loops for that page visit regardless of device preference.

Edit [diagnostic.php](app/views/diagnostic.php) and [process-icon.php](app/views/process-icon.php) for the artwork and [maintenance-motion.css](public/assets/maintenance-motion.css) for timing.

## Homepage animation

The laptop, tools and screen are drawn in [app/views/laptop.php](app/views/laptop.php). The keyboard and internal components use a shared coordinate system. Change the colours or the 12-second cycle in [laptop.css](public/assets/laptop.css).

The diagnostic starts automatically without playback controls. [scenes.js](public/assets/scenes.js) pauses it when the hero leaves the viewport and resumes it on return. Reduced motion keeps the diagnostic running with less background movement. Playback needs no MP4 files, external libraries or network services.

The US and Canada map uses local SVG artwork. Edit city coordinates, labels and routes in [map.php](app/views/map.php) and movement in [map.css](public/assets/map.css). Signals and markers are illustrative. Verify service coverage before publishing. Both animations start automatically and pause offscreen.

## Policy drafts and publication review

Find the six templates in [app/views/policies](app/views/policies). [app/config/policies.php](app/config/policies.php) controls the allowed routes, display names, inquiry subjects, version date and review label. Edit the review label and date when approved. Keep a versioned copy of any terms incorporated into an order.

The policy text proposes business terms. It does not activate recurring billing, remote access, recording, cancellation or refunds. The contact form records a request locally. Assign a person to monitor the inbox, confirm receipt, verify authority and handle requests before using it with customers.

- **Refunds**. Confirm the full and partial refund criteria, separately approved purchases, two-business-day acknowledgment target, ten-business-day decision target and five-business-day initiation period after approval. Confirm that your payment provider can return funds to the original payment method.
- **Cancellations**. Confirm free cancellation before work begins, the renewal cutoff, coverage through the paid period and refunds for unused time if US Digi Care ends coverage early.
- **Orders**. Confirm the legal contracting name, address, service hours, pricing, support regions, plan limits and warranties. Define units and response targets in each order. Confirm that the appointment and renewal process collects and records express approval.
- **Privacy**. Document hosting, server logs, payment and support providers, cross-border transfers, retention and deletion schedules, and privacy and appeal handling. The PHP form does not automatically purge records. Revisit the notices before enabling advertising, chat or other data collection.
- **Remote support**. Verify that staff can pause control, obtain separate permissions, end temporary access and revoke managed access as described. Confirm recording practices and how clients can reach someone promptly.
- **Legal review**. Ask qualified counsel to review the documents for the customer types and US states and Canadian provinces actually served. The drafts do not establish compliance in any particular jurisdiction.

### Background guidance for review

For privacy scope and handling, see the [Texas Attorney General](https://www.texasattorneygeneral.gov/consumer-protection/file-consumer-complaint/consumer-privacy-rights/texas-data-privacy-and-security-act) and the [Office of the Privacy Commissioner of Canada](https://www.priv.gc.ca/en/privacy-topics/privacy-laws-in-canada/the-personal-information-protection-and-electronic-documents-act-pipeda/p_principle/). For customer verification and remote support risks, see the [FTC’s guidance on tech support scams](https://consumer.ftc.gov/articles/how-spot-avoid-and-report-tech-support-scams). For contract review, see [Canada’s Office of Consumer Affairs](https://www.ised-isde.canada.ca/site/office-consumer-affairs/en/modern-marketplace/contracts). The proposed refund timelines are business choices.

## About US Digi Care

Edit [about.php](app/views/about.php) for the story and four reasons to choose US Digi Care. [about.css](public/assets/about.css) controls the layout. The workbench scene is illustrative. The animated shield in [support-stack.svg](public/assets/img/support-stack.svg) respects reduced motion. Before publishing, verify that the approval, scheduling and follow-up practices described match the way your team operates.

## Temporary Hostinger deployment

The [temporary US Digi Care site](https://velvety-darkgray-fish-49.hostingersite.com/) uses the `hostinger` branch of `MaheshKumarPratihar/usdigicare`. Edit `main` only. GitHub Actions validates pull requests and pushes to `main`. After a successful push or a manual run on `main`, the publish job updates the deployment branch if the site files changed. Hostinger watches that branch. No hosting credentials are stored in GitHub Actions.

Run `bash scripts/hostinger.sh` to test the package from the current commit without publishing. The package includes the front controller, assets, Apache rules and the PHP application under a protected `_app/` directory. The private `storage/` directory sits alongside `public_html/` and stays on the server across deployments. Monitor it for inquiries and reviews. The local color preview and local submissions are excluded.
