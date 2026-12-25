# MCSJC Joomla! Site Template

A responsive Joomla site template for the Mandera Community Social Justice Center (MCSJC), developed by BAGOVI TECHNOLOGIES to reproduce the supplied homepage reference.

## Target platform

- Joomla 6.x (requested target: Joomla 6.2.2)
- Site/front-end template
- Template folder/element: `tpl_mcsjc`
- Template version: 1.0.0

The package uses Joomla's template document/WebAssetManager and `jdoc:include` conventions. Joomla's template manifest declares module positions and installable assets.

## Visual system

- Navy: `#092d59` / deep navy `#061f42`
- Green: `#087b3d`
- Gold: `#f6c900`
- White and pale grey surfaces
- Responsive desktop, tablet and mobile layouts

## Install

1. Clone or download the repository to a workstation with PHP deployment tools not required; the only packaging dependency is the `zip` utility.
2. Run `bash package.sh` from the repository root. This creates `mcsjc-joomla-template-1.0.0.zip` with the Joomla manifest at the archive root.
3. In Joomla Administrator, open **System → Install → Extensions** and upload that generated ZIP.
4. Open **System → Site Templates → Styles**.
5. Set **MCSJC** as the default site template.

## Homepage content setup

The homepage is built from Joomla modules so that the organisation can edit content in the administrator without changing PHP. Create **Custom** modules and assign them to the positions below. Set each module to display on the Home menu item. Use images from the Joomla Media Manager for the photo cards and hero background.

| Position | Recommended module content |
|---|---|
| `topbar-left` | Email and postal address |
| `topbar-social` | Social profile links |
| `header-logo` | Optional official crest/logo image |
| `header-search` | Joomla Search module |
| `header-cta` | Get Involved call-to-action link |
| `menu` | Joomla Menu module; select the main navigation menu |
| `hero` | Hero heading, supporting copy, background image and action links |
| `vision`, `mission`, `values` | Three institutional pillars |
| `programme-1` … `programme-7` | Seven programme cards with image, title and link |
| `programmes-more` | Learn More About Our Programmes link |
| `about-image` | Community / fieldwork image |
| `about-content` | About MCSJC introduction and Read More link |
| `objectives` | Objectives heading and checklist |
| `news-1` … `news-4` | Four latest-news cards with image, date, title and link |
| `newsletter` | Newsletter sign-up module or form |
| `partners` | Partner logos and names |
| `footer-brand` | Official logo, organisation name and strapline |
| `footer-links` | Footer quick-links menu |
| `footer-contact` | Address, email and contact details |
| `footer-social` | Social links/icons |
| `footer-bottom` | Optional additional footer content |

For the inner pages, use the standard Joomla component output. The template provides `breadcrumbs`, `content-top`, `content-bottom` and `sidebar` positions.

## Content and imagery

The design reference contains photographic imagery and partner marks. Those are intentionally supplied as editable Joomla module content, not embedded as copied or invented assets. Upload MCSJC-approved photographs, crest and partner logos to Joomla Media Manager, then reference them from the corresponding Custom modules. Use descriptive alt text and ensure the organisation has permission to publish each image/logo.

## Notes

- The template does not create Joomla articles, menus, contacts, newsletter subscriptions or social accounts. These are configured through Joomla modules/components.
- The hero, programme cards, news cards and partner logos are content modules; populate them to reproduce the complete reference homepage. The hero section has a photographic background hook at `templates/tpl_mcsjc/images/hero-placeholder.jpg`; replace that file with an MCSJC-approved hero photograph after installation (or customise the hero module's background).
- Template options include a homepage-layout switch and an editable footer strapline.
- Verify the package on a clean Joomla 6.2.2 staging installation before production use.
