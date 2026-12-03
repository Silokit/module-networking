---
name: silokit-module-networking
description: Use when an app needs: Networks, firewalls, DNS and certificate integration. Not yet built (skeleton).
---

1. Reach this module only through Core: `$kit->extension('networking')`. Never import its classes.
2. It is a skeleton. Don't call anything beyond the Registry entry until its contracts exist.
3. It does not own: Domains (module-domain).
