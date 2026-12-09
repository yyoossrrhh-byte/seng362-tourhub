#!/bin/bash
# TourHub test suite: 13 cases over HTTP against a locally running server.
# Usage:
#   DB_DRIVER=sqlite php tests/seed_sqlite.php
#   DB_DRIVER=sqlite php -S 127.0.0.1:8099 -t public &
#   bash tests/run_tests.sh

BASE="http://127.0.0.1:8099/index.php"
JAR_A=$(mktemp)   # cookies for user A
JAR_B=$(mktemp)   # cookies for user B
PASS=0; FAIL=0
TOMORROW=$(date -d "+1 day" +%F)
YESTERDAY=$(date -d "-1 day" +%F)

check() { # check <id> <name> <expected-substring> <actual-output>
    if echo "$4" | grep -q "$3"; then
        echo "PASS | $1 | $2"
        PASS=$((PASS+1))
    else
        echo "FAIL | $1 | $2"
        FAIL=$((FAIL+1))
    fi
}

# 1. Public tour catalogue loads without login
OUT=$(curl -s "$BASE")
check 1 "Tour catalogue loads" "Explore local tours" "$OUT"

# 2. Login page loads
OUT=$(curl -s "$BASE?r=login")
check 2 "Login page loads" "Log in" "$OUT"

# 3. Register user A (follow redirect to the bookings page)
OUT=$(curl -s -c "$JAR_A" -L -d "name=User A&email=a@test.com&password=secret1" "$BASE?r=register")
check 3 "Register a new user" "My bookings" "$OUT"

# 4. Duplicate email is rejected
OUT=$(curl -s -d "name=Other&email=a@test.com&password=secret2" "$BASE?r=register")
check 4 "Duplicate email rejected" "already registered" "$OUT"

# 5. Wrong password is rejected
OUT=$(curl -s -d "email=a@test.com&password=wrongpass" "$BASE?r=login")
check 5 "Wrong password rejected" "Wrong email or password" "$OUT"

# 6. Private page redirects when logged out
OUT=$(curl -s -o /dev/null -w "%{http_code} %{redirect_url}" "$BASE?r=bookings")
check 6 "Private page needs login" "index.php?r=login" "$OUT"

# 7. Create a valid booking
OUT=$(curl -s -b "$JAR_A" -L -d "tour_id=2&tour_date=$TOMORROW&people=3&notes=Window seats" "$BASE?r=bookings/new")
check 7 "Create valid booking" "Edge of the World" "$OUT"

# 8. Total price is calculated (280 x 3)
check 8 "Total price calculated" "840.00 SAR" "$OUT"

# 9. Past date is rejected
OUT=$(curl -s -b "$JAR_A" -d "tour_id=2&tour_date=$YESTERDAY&people=2&notes=Old" "$BASE?r=bookings/new")
check 9 "Past date rejected" "cannot be in the past" "$OUT"

# 10. Too many people is rejected
OUT=$(curl -s -b "$JAR_A" -d "tour_id=2&tour_date=$TOMORROW&people=25&notes=Big group" "$BASE?r=bookings/new")
check 10 "Over 10 people rejected" "between 1 and 10" "$OUT"

# 11. Update the booking (find its id first)
ID=$(curl -s -b "$JAR_A" "$BASE?r=bookings" | grep -oE 'r=bookings/edit&id=[0-9]+' | head -1 | grep -oE '[0-9]+$')
OUT=$(curl -s -b "$JAR_A" -L -d "tour_id=4&tour_date=$TOMORROW&people=2&notes=Changed" "$BASE?r=bookings/edit&id=$ID")
check 11 "Update booking" "Abha Mountains" "$OUT"

# 12. User B cannot edit user A's booking (expects 404 page)
curl -s -c "$JAR_B" -d "name=User B&email=b@test.com&password=secret3" "$BASE?r=register" > /dev/null
OUT=$(curl -s -b "$JAR_B" "$BASE?r=bookings/edit&id=$ID")
check 12 "Other user cannot edit" "Page not found" "$OUT"

# 13. Delete the booking
OUT=$(curl -s -b "$JAR_A" -L -d "id=$ID" "$BASE?r=bookings/delete")
if echo "$OUT" | grep -q "Abha Mountains"; then
    echo "FAIL | 13 | Delete booking"
    FAIL=$((FAIL+1))
else
    echo "PASS | 13 | Delete booking"
    PASS=$((PASS+1))
fi

echo "----"
echo "Total: $((PASS+FAIL))  Passed: $PASS  Failed: $FAIL"
rm -f "$JAR_A" "$JAR_B"
[ "$FAIL" -eq 0 ]
