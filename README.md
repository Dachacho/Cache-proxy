# Cache proxy

## Overview
A simple Laravel proxy that forwards requests to an upstream API and caches GET responses.

## How it works
- Forwards requests to `jsonplaceholder.typicode.com` (placeholder URL just to test)
- Normalizes query parameters
- Filters headers before forwarding
- Caches GET responses using a generated cache key

## Cache key includes
- Full URL (normalized query)
- Selected headers only:
    - `Accept`
    - `Accept-Language`
    - `Authorization` (or user identity)

## Behavior
- GET → cached (`X-Cache-Hit - HIT/MISS` header returned)
- Other methods → directly forwarded (no cache)

## Notes
- Hop-by-hop headers are removed
- Cache is deterministic and order-independent
