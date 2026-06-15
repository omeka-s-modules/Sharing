# Sharing
Omeka S module for sharing content via 1) Social Media and 2) Embedding Omeka S content in other sites

See the [Omeka S user manual](http://omeka.org/s/docs/user-manual/modules/sharing/) for user documentation.

## Per-page metadata

Items and media expose a description and image automatically, but ordinary site
pages have none, so their Open Graph / search-engine tags are limited. To set
these per page, add the **Page metadata** block to the page. It is invisible on
the live page and lets you provide:

- a **Description**, emitted as both `<meta name="description">` and
  `<meta property="og:description">`, and
- an optional **Sharing image** (`og:image`) that overrides the image Omeka would
  otherwise pick from the page's attachments.

## Installation

See general end user documentation for [Installing a module](http://omeka.org/s/docs/user-manual/modules/#installing-modules)

# Copyright

Sharing is Copyright © 2016-present Corporation for Digital Scholarship, Vienna, Virginia, USA http://digitalscholar.org

The Corporation for Digital Scholarship distributes the Omeka source code
under the GNU General Public License, version 3 (GPLv3). The full text
of this license is given in the license file.

The Omeka name is a registered trademark of the Corporation for Digital Scholarship.

Third-party copyright in this distribution is noted where applicable.

All rights not expressly granted are reserved.
