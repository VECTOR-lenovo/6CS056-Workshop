#!/bin/bash
# Quick check of every API endpoint. Run with the server started:
#   php artisan serve
# Usage: bash test-api.sh

BASE=http://127.0.0.1:8000/api
H=(-H "Accept: application/json" -H "Content-Type: application/json")

echo "--- POST /students (expect 201)"
curl -s -i "${H[@]}" -X POST $BASE/students \
  -d '{"name":"Ram Sharma","email":"ram@example.com","phone":"9800000000","address":"Biratnagar","date_of_birth":"2003-05-14"}' | head -n 20

echo; echo "--- POST /students with empty body (expect 422)"
curl -s -i "${H[@]}" -X POST $BASE/students -d '{}' | head -n 20

echo; echo "--- GET /students (expect 200)"
curl -s -i "${H[@]}" $BASE/students | head -n 20

echo; echo "--- GET /students/1 (expect 200)"
curl -s -i "${H[@]}" $BASE/students/1 | head -n 20

echo; echo "--- GET /students/9999 (expect 404)"
curl -s -i "${H[@]}" $BASE/students/9999 | head -n 5

echo; echo "--- PUT /students/1 (expect 200)"
curl -s -i "${H[@]}" -X PUT $BASE/students/1 \
  -d '{"name":"Ram K. Sharma","email":"ram@example.com","phone":"9811111111"}' | head -n 20

echo; echo "--- POST /courses (expect 201)"
curl -s -i "${H[@]}" -X POST $BASE/courses \
  -d '{"name":"Laravel Basics","description":"Intro to Laravel","duration":8,"fee":4500,"difficulty":"Easy","is_active":true}' | head -n 20

echo; echo "--- POST /courses with bad difficulty (expect 422)"
curl -s -i "${H[@]}" -X POST $BASE/courses \
  -d '{"name":"Bad","duration":8,"fee":100,"difficulty":"Extreme"}' | head -n 20

echo; echo "--- GET /courses (expect 200)"
curl -s -i "${H[@]}" $BASE/courses | head -n 20

echo; echo "--- PUT /courses/1 (expect 200)"
curl -s -i "${H[@]}" -X PUT $BASE/courses/1 \
  -d '{"name":"Laravel Basics","duration":10,"fee":5000,"difficulty":"Medium","is_active":true}' | head -n 20

echo; echo "--- DELETE /courses/1 (expect 204)"
curl -s -i "${H[@]}" -X DELETE $BASE/courses/1 | head -n 5

echo; echo "--- DELETE /students/1 (expect 204)"
curl -s -i "${H[@]}" -X DELETE $BASE/students/1 | head -n 5
