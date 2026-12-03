# silokit/module-networking: Networking

> **Status: SCAFFOLD. Interfaces and implementation are not yet complete. Read the architecture and open decisions before contributing.**

| | |
| --- | --- |
| **Module ID** | `networking` (`$kit->extension('networking')`) |
| **Composer** | `silokit/module-networking` |
| **Platform** | Infrastructure Platform |
| **Scheduled** | Gate 5 ([D33](https://github.com/Silokit/docs/blob/main/decisions.md#d33)) |
| **Status** | SCAFFOLDED, 0.1.0-dev, not released |
| **Owner** | TBD (`silokit-networking`) |
| **Architecture** | [SK-ARCH-13 v13.0 Rev 3](https://github.com/Silokit/docs/blob/main/spec/sk-arch-13-r3-PROPOSED.md) §10.8; this module approved by the BDFL on 3 Dec 2026 ([D36](https://github.com/Silokit/docs/blob/main/decisions.md#d36)) |

## 1. Purpose

Model and integrate network resources and policies: networks, subnets, firewalls, and DNS and certificate lifecycle at the infrastructure level.

## 2. What this module must achieve

- Network and subnet abstractions
- Firewall and security-group integration
- DNS and certificate lifecycle integration
- Private/public network boundaries
- Connectivity health
- Provider-neutral networking contracts

## 3. Scope and ownership

Network resource records and firewall rules.

## 4. Non-responsibilities

- Customer domains (`module-domain`)

## 5. Consumers

`module-infrastructure`, `module-gateway`, `silokit/cloud`. Applications never import this module's classes: they reach it through Core
(`$kit->extension('networking')`), and `silokit module install networking` adds it to their `composer.json`.

## 6. Dependencies

- `silokit/module-core-contracts` (the only build-time dependency, D27)
- `module-infrastructure` contracts
- Network adapters

Dependencies between modules go through declared contracts, never another module's classes or
tables (SK-ARCH-13 §20). The manifest declares no module dependencies yet.

## 7. Public contracts and capabilities

| Capability | Contract | Status |
| --- | --- | --- |
| `networking.extension` | `SiloKit\Contracts\Module\Extension` (Registry entry: `NetworkingExtension`) | Implemented (placeholder) |
| The responsibilities in §2 | To be drafted in `Silokit/contracts`, then `module-core-contracts` | Proposed |

## 8. Events

Proposed: `network.rule_changed`. Every event is versioned, carries Silo and correlation context, goes through the
Outbox and never carries secrets (SK-ARCH-13 §13).

## 9. Security and isolation

Firewall and DNS changes are sensitive changes: approval and audit.

Deny by default: every action passes Core Policy and is audited. Never Raw: no raw database, HTTP,
shell or environment access outside approved adapters; Sniffer Dog's install scan enforces this.
The manifest grants **no** database, network, secret or Policy-action permissions yet; widen it only
together with the code and tests that need it.

## 10. Persistence and lifecycle

Network records in the Hub. Migrations only add; Core runs them (D31 C5). Every business table carries
`silo_id` and is protected with `silokit_protect_table()`.

## 11. Testing and conformance

Private networks stay private; rule changes need approval.

Each module needs unit, integration (PostgreSQL), contract/conformance, failure-mode and
Silo-isolation tests (SK-ARCH-13 §22.2). Adapters must pass the canonical conformance suite (§22.6).

## 12. Development status

- **Exists:** the Registry entry (`src/Networking/NetworkingExtension.php`), a least-privilege manifest
  (`silokit-module.json`), a unit test that the extension and manifest names match, a conformance
  test that validates the manifest against contracts 0.2.0, and CI.
- **Missing:** everything in §2. Nothing in §2 is built.
- **Verified:** `composer test` passes; Core's Registry accepts the module.

## 13. Where to start

1. Read this README, `docs/architecture.md` and SK-ARCH-13 §10.8.
2. Define network and firewall contracts
3. Agree the DNS boundary with `module-domain`
4. Add Silo-isolation and Policy tests before any feature code.
5. Open an ADR in `docs/decisions/` before changing a boundary above.

```bash
COMPOSER=composer.local.json composer install   # path repos to ../module-core-contracts and ../module-core
git clone https://github.com/Silokit/contracts .contracts && git -C .contracts checkout v0.2.0
composer test
```

## 14. Open decisions

- Where infrastructure DNS ends and customer domain DNS begins
- Every interface below is proposed until it is approved in `Silokit/contracts`.
