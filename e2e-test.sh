#!/bin/bash

# E2E Test Script for Sesame Work Entry API
# Tests: Create User -> Login -> Create Work Entry -> Finish Work Entry -> Show Result

BASE_URL="http://localhost:8080/api"
TIMESTAMP=$(date +%s)
EMAIL="test-e2e-${TIMESTAMP}@example.com"

echo "=== E2E Test Starting ==="
echo ""

# 1. Create User
echo "1. Creating user..."
USER_RESPONSE=$(curl -s -X POST "${BASE_URL}/users" \
  -H "Content-Type: application/json" \
  -d "{\"name\":\"Test User\",\"email\":\"${EMAIL}\",\"password\":\"password123\"}")
echo "Response: ${USER_RESPONSE}"
USER_ID=$(echo $USER_RESPONSE | grep -o '"id":"[^"]*"' | cut -d'"' -f4)
echo "User ID: ${USER_ID}"
echo ""

# 2. Login
echo "2. Logging in..."
LOGIN_RESPONSE=$(curl -s -X POST "http://localhost:8080/api/auth/login" \
  -H "Content-Type: application/json" \
  -d "{\"email\":\"${EMAIL}\",\"password\":\"password123\"}")
echo "Response: ${LOGIN_RESPONSE}"
TOKEN=$(echo $LOGIN_RESPONSE | grep -o '"token":"[^"]*"' | cut -d'"' -f4)
echo "Token obtained: ${TOKEN:0:50}..."
echo ""

# 3. Create Work Entry
echo "3. Creating work entry..."
ENTRY_RESPONSE=$(curl -s -X POST "${BASE_URL}/work-entries" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer ${TOKEN}" \
  -d "{\"userId\":\"${USER_ID}\"}")
echo "Response: ${ENTRY_RESPONSE}"
ENTRY_ID=$(echo $ENTRY_RESPONSE | grep -o '"id":"[^"]*"' | cut -d'"' -f4)
echo "Work Entry ID: ${ENTRY_ID}"
echo ""

# 4. Finish Work Entry
echo "4. Finishing work entry..."
FINISH_RESPONSE=$(curl -s -X POST "${BASE_URL}/work-entries/${ENTRY_ID}/finish" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer ${TOKEN}" \
  -d "{\"endDate\":\"$(date -u +%Y-%m-%dT%H:%M:%S+00:00)\"}")
echo "Response: ${FINISH_RESPONSE}"
echo ""

# 5. Get Work Entry to verify
echo "5. Fetching work entry to verify..."
GET_RESPONSE=$(curl -s -X GET "${BASE_URL}/work-entries/${ENTRY_ID}" \
  -H "Authorization: Bearer ${TOKEN}")
echo "Response: ${GET_RESPONSE}"
echo ""

# 6. Check Elasticsearch indices
echo "6. Checking Elasticsearch indices..."
echo ""
echo "Users index:"
ES_USERS=$(curl -s -X GET "http://localhost:9200/users/_search?size=5" 2>/dev/null || echo "Not available")
echo "${ES_USERS}" | head -c 500
echo ""
echo ""
echo "Work entries index:"
ES_ENTRIES=$(curl -s -X GET "http://localhost:9200/work_entries/_search?size=5" 2>/dev/null || echo "Not available")
echo "${ES_ENTRIES}" | head -c 500
echo ""

echo "=== E2E Test Complete ==="
