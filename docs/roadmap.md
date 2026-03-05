# Implementation Roadmap

1. Foundation and schema
   - finalize migrations, auth/session security, plan enforcement service.
2. Queue + processing pipeline
   - implement `jobs` claim/lock/retry flow with adapter abstraction.
3. API v1
   - async submission endpoints, idempotency keys, rate-limit middleware.
4. Billing
   - Stripe + Razorpay checkout, webhook verification, dunning states.
5. Product surfaces
   - dashboard, billing portal, affiliate center, admin console, i18n pages.
6. Hardening and launch
   - abuse controls, backup/restore drill, load tests, observability baselines.
