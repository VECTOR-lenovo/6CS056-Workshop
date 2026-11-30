# Workshop 3 Report: REST API

**Name:**
**Module:** 6CS056
**GitHub repository (Workshop3 branch):** <paste link here>

## 1. Student API

| # | Endpoint | Method | Expected status | Screenshot |
|---|----------|--------|-----------------|------------|
| 1 | /api/students | GET | 200 | |
| 2 | /api/students | POST (valid) | 201 | |
| 3 | /api/students | POST (invalid) | 422 | |
| 4 | /api/students/{id} | GET | 200 | |
| 5 | /api/students/9999 | GET | 404 | |
| 6 | /api/students/{id} | PUT | 200 | |
| 7 | /api/students/{id} | DELETE | 204 | |

## 2. Course API

| # | Endpoint | Method | Expected status | Screenshot |
|---|----------|--------|-----------------|------------|
| 1 | /api/courses | GET | 200 | |
| 2 | /api/courses | POST (valid) | 201 | |
| 3 | /api/courses | POST (invalid difficulty) | 422 | |
| 4 | /api/courses/{id} | GET | 200 | |
| 5 | /api/courses/9999 | GET | 404 | |
| 6 | /api/courses/{id} | PUT | 200 | |
| 7 | /api/courses/{id} | DELETE | 204 | |

## 3. What I learned

- Why the API has its own controllers instead of reusing the web ones:
- What an API Resource does:
- Why 201 and 204 are used instead of 200:
