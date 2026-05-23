#!/usr/bin/env bash
# SecureWP Sentinel REST Load Test
# 
# Simulates concurrent traffic to the analytics API endpoint.
# Make sure to replace YOUR_DOMAIN with the local test domain.

if ! command -v ab &> /dev/null; then
    echo "❌ Error: Apache Benchmark ('ab') is not installed."
    echo "Install it or use an alternative like wrk."
    exit 1
fi

DOMAIN=${1:-"http://localhost"}
ENDPOINT="/wp-json/securewp/v1/analytics/summary"
URL="${DOMAIN}${ENDPOINT}"

echo "🚀 Starting REST Load Test on ${URL}..."
echo "Simulating 1,000 total requests with 100 concurrent users."

# -n = total requests
# -c = concurrency
ab -n 1000 -c 100 "${URL}"

echo "✅ Load test complete. Check 'Requests per second' to verify caching efficiency."
