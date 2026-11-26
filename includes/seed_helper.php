<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Showcase & Demo Data Seeder (includes/seed_helper.php)
 * ==============================================================
 * Automatically ensures full demonstration data for project showcase:
 * - Date: 2026-11-28 (Showcase Day) + surrounding days
 * - Multi-city routes across Bangladesh (Dhaka, Jessore, CTG, Cox, Khulna, etc.)
 * - AC & Non-AC buses, Economy & Business Class, Day & Night departures
 * - Pre-booked sample seats for interactive cabin map demonstration
 * - Demo PNR bookings for My Bookings, Ticket Print, and Cancellation
 */

function seed_showcase_data(PDO $pdo) {
    try {
        // 1. Ensure Operator Exists
        $op_check = $pdo->query("SELECT operator_id FROM operators WHERE operator_id = 1")->fetch();
        if (!$op_check) {
            $pdo->exec("
                INSERT INTO operators (operator_id, operator_name, contact_number, email, address)
                VALUES (1, 'TRAVEL 69 Paribahan Ltd.', '+880 9612-696969', 'support@travel69.com', 'Motijheel Commercial Area, Dhaka - 1000')
            ");
        }

        // 2. Ensure Fleet Buses Exist (AC and Non AC)
        $buses_data = [
            [1, 'TRAVEL 69 Premium AC', 'Premium AC', 'AC', 'Single Deck', 'Economy Class', 36, 'Dhaka Metro-BA-11-2069', 'assets/images/buses/premium-ac.jpg', 'Dual Zone AC, Reclining Soft Seats, High-Speed Wi-Fi, USB Fast Charging, Mineral Water'],
            [2, 'TRAVEL 69 Business Class', 'Business Class', 'AC', 'Single Deck', 'Business Class', 30, 'Dhaka Metro-BA-11-3069', 'assets/images/buses/business-class.jpg', '2+1 Luxury Seating, Full Calf Support, Snacks, Reading Lamp, Blankets, Charging Ports'],
            [3, 'TRAVEL 69 Sleeper Coach', 'Sleeper Coach', 'AC', 'Double Deck', 'Business Class', 28, 'Dhaka Metro-BA-11-4069', 'assets/images/buses/sleeper-coach.jpg', 'Private Sleeping Berths, Clean Bedding & Pillows, Curtains, Climate Control, Mineral Water'],
            [4, 'TRAVEL 69 Economy Express', 'Non-AC Economy', 'Non AC', 'Single Deck', 'Standard', 40, 'Dhaka Metro-BA-11-5069', 'assets/images/buses/economy.jpg', 'Comfortable Pushback Seats, Air Ventilation, Music System, Punctual Highway Service'],
            [5, 'TRAVEL 69 Executive AC', 'Executive AC', 'AC', 'Single Deck', 'Business Class', 32, 'Dhaka Metro-BA-11-6069', 'assets/images/buses/premium-ac.jpg', 'Air Conditioned, Pushback Luxury Seats, Wi-Fi, Water Bottle, USB Charging'],
            [6, 'TRAVEL 69 Deluxe Non-AC', 'Deluxe Non-AC', 'Non AC', 'Single Deck', 'Standard', 40, 'Dhaka Metro-BA-11-7069', 'assets/images/buses/economy.jpg', 'Comfortable 2+2 Pushback Seats, Large Luggage Space, Music System, First Aid'],
            [7, 'TRAVEL 69 Classic Non-AC', 'Classic Non-AC', 'Non AC', 'Single Deck', 'Standard', 44, 'Dhaka Metro-BA-11-8069', 'assets/images/buses/economy.jpg', 'Well-Ventilated Cabin, Clean Seats, Punctual Service, Safe Highway Driving']
        ];

        $bus_stmt = $pdo->prepare("
            INSERT INTO buses (bus_id, operator_id, bus_name, bus_type, coach_type, deck_type, seat_class, total_seats, registration_number, image, features)
            VALUES (?, 1, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE 
                bus_name = VALUES(bus_name),
                bus_type = VALUES(bus_type),
                coach_type = VALUES(coach_type),
                deck_type = VALUES(deck_type),
                seat_class = VALUES(seat_class),
                total_seats = VALUES(total_seats)
        ");

        foreach ($buses_data as $b) {
            $bus_stmt->execute($b);
        }

        // 3. Ensure Key Routes Exist
        $routes_data = [
            ['Dhaka', 'Jessore', '205 km', '4 hrs 15 mins', 'Via Keshabpur-Jessore-Narail-Padma Bridge'],
            ['Jessore', 'Dhaka', '205 km', '4 hrs 15 mins', 'Via Padma Bridge Expressway'],
            ['Dhaka', 'Chattogram', '248 km', '5 hrs 30 mins', 'Via Dhaka-Chittagong Highway'],
            ['Chattogram', 'Dhaka', '248 km', '5 hrs 30 mins', 'Via Dhaka-Chittagong Highway'],
            ['Dhaka', 'Cox\'s Bazar', '398 km', '9 hrs 00 mins', 'Via Chittagong & Marine Drive'],
            ['Cox\'s Bazar', 'Dhaka', '398 km', '9 hrs 00 mins', 'Via Chittagong Highway'],
            ['Dhaka', 'Khulna', '225 km', '4 hrs 30 mins', 'Via Padma Bridge & Bhanga Expressway'],
            ['Khulna', 'Dhaka', '225 km', '4 hrs 30 mins', 'Via Padma Bridge'],
            ['Dhaka', 'Satkhira', '280 km', '5 hrs 30 mins', 'Via Padma Bridge & Khulna Bypass'],
            ['Satkhira', 'Dhaka', '280 km', '5 hrs 30 mins', 'Via Padma Bridge'],
            ['Dhaka', 'Benapole', '245 km', '5 hrs 00 mins', 'Via Padma Bridge & Jessore'],
            ['Benapole', 'Dhaka', '245 km', '5 hrs 00 mins', 'Via Padma Bridge'],
            ['Dhaka', 'Barishal', '180 km', '3 hrs 45 mins', 'Via Padma Bridge & Bhanga-Barishal Highway'],
            ['Barishal', 'Dhaka', '180 km', '3 hrs 45 mins', 'Via Padma Bridge'],
            ['Dhaka', 'Sylhet', '241 km', '6 hrs 00 mins', 'Via Dhaka-Sylhet Highway'],
            ['Sylhet', 'Dhaka', '241 km', '6 hrs 00 mins', 'Via Dhaka-Sylhet Highway'],
            ['Dhaka', 'Rajshahi', '256 km', '5 hrs 45 mins', 'Via Bangabandhu Bridge & Jamuna'],
            ['Rajshahi', 'Dhaka', '256 km', '5 hrs 45 mins', 'Via Bangabandhu Bridge'],
            ['Dhaka', 'Rangpur', '305 km', '7 hrs 30 mins', 'Via Jamuna Bridge & Bogura'],
            ['Rangpur', 'Dhaka', '305 km', '7 hrs 30 mins', 'Via Jamuna Bridge'],
            ['Dhaka', 'Bogura', '220 km', '4 hrs 45 mins', 'Via Bangabandhu Jamuna Bridge'],
            ['Bogura', 'Dhaka', '220 km', '4 hrs 45 mins', 'Via Jamuna Bridge'],
            ['Dhaka', 'Cumilla', '98 km', '2 hrs 15 mins', 'Via Meghna Bridge & Daudkandi'],
            ['Cumilla', 'Dhaka', '98 km', '2 hrs 15 mins', 'Via Meghna Bridge'],
            ['Dhaka', 'Mymensingh', '122 km', '3 hrs 00 mins', 'Via Gazipur-Mymensingh 4-Lane Highway'],
            ['Mymensingh', 'Dhaka', '122 km', '3 hrs 00 mins', 'Via Gazipur-Mymensingh Highway']
        ];

        $route_insert = $pdo->prepare("
            INSERT INTO routes (from_city, to_city, distance, estimated_duration, via_route)
            SELECT ?, ?, ?, ?, ?
            WHERE NOT EXISTS (
                SELECT 1 FROM routes WHERE from_city = ? AND to_city = ?
            )
        ");

        foreach ($routes_data as $rd) {
            $route_insert->execute([$rd[0], $rd[1], $rd[2], $rd[3], $rd[4], $rd[0], $rd[1]]);
        }

        // 4. Fetch all route IDs for trip generation
        $routes_map = [];
        $r_stmt = $pdo->query("SELECT route_id, from_city, to_city FROM routes");
        while ($r = $r_stmt->fetch()) {
            $key = strtolower(trim($r['from_city'])) . '_' . strtolower(trim($r['to_city']));
            $routes_map[$key] = (int)$r['route_id'];
        }

        // 5. Target Showcase Dates: Specifically 2026-11-28 + surrounding days + Today & upcoming
        $target_dates = [
            '2026-11-28', // Showcase Date
            '2026-11-27',
            '2026-11-29',
            '2026-11-30',
            date('Y-m-d'), // Today
            date('Y-m-d', strtotime('+1 day')),
            date('Y-m-d', strtotime('+2 days')),
            date('Y-m-d', strtotime('+3 days')),
            date('Y-m-d', strtotime('+7 days'))
        ];
        $target_dates = array_unique($target_dates);

        // Core routes to populate heavily for demo
        $core_routes = [
            ['Dhaka', 'Jessore', 1050, 1350, 750, 'MONIHER, NEW MARKET, BUS STAND', 'Gabtoli, Sayedabad, Arambagh'],
            ['Jessore', 'Dhaka', 1050, 1350, 750, 'Gabtoli, Sayedabad, Arambagh', 'MONIHER, NEW MARKET'],
            ['Dhaka', 'Chattogram', 1200, 1600, 800, 'DAM PARA, AK KHAN, GEC CIRCLE', 'Sayedabad, Arambagh, Kamalapur'],
            ['Chattogram', 'Dhaka', 1200, 1600, 800, 'Sayedabad, Arambagh, Kamalapur', 'DAM PARA, AK KHAN, GEC'],
            ['Dhaka', 'Cox\'s Bazar', 1600, 2200, 1100, 'KOLATOLI BEACH, DOLPHIN MOR', 'Sayedabad, Abdullahpur, Gabtoli'],
            ['Cox\'s Bazar', 'Dhaka', 1600, 2200, 1100, 'Sayedabad, Abdullahpur, Gabtoli', 'KOLATOLI POINT, DOLPHIN MOR'],
            ['Dhaka', 'Khulna', 1100, 1450, 750, 'ROYAL MOR, SONADANGA TERMINAL', 'Gabtoli, Sayedabad (Padma Bridge)'],
            ['Khulna', 'Dhaka', 1100, 1450, 750, 'Gabtoli, Sayedabad', 'ROYAL MOR, SONADANGA'],
            ['Dhaka', 'Satkhira', 1150, 1500, 800, 'CENTRAL BUS TERMINAL, KHALISHPUR', 'Gabtoli, Sayedabad'],
            ['Satkhira', 'Dhaka', 1150, 1500, 800, 'Gabtoli, Sayedabad', 'CENTRAL TERMINAL'],
            ['Dhaka', 'Benapole', 1100, 1450, 800, 'BENAPOLE BORDER, CHECKPOST COUNTER', 'Gabtoli, Sayedabad'],
            ['Benapole', 'Dhaka', 1100, 1450, 800, 'Gabtoli, Sayedabad', 'BENAPOLE BORDER'],
            ['Dhaka', 'Barishal', 950, 1300, 650, 'NATHULLABAD TERMINAL', 'Sayedabad (Padma Bridge Express)'],
            ['Barishal', 'Dhaka', 950, 1300, 650, 'Sayedabad', 'NATHULLABAD TERMINAL'],
            ['Dhaka', 'Sylhet', 1100, 1500, 750, 'KADAMTOLI BUS STAND, SUBIDBAZAR', 'Sayedabad, Gabtoli'],
            ['Sylhet', 'Dhaka', 1100, 1500, 750, 'Sayedabad, Gabtoli', 'KADAMTOLI STAND'],
            ['Dhaka', 'Rajshahi', 1200, 1550, 850, 'SHIROTHOIL, RAILGATE', 'Gabtoli, Kalyanpur, Abdullahpur'],
            ['Rajshahi', 'Dhaka', 1200, 1550, 850, 'Gabtoli, Kalyanpur', 'SHIROTHOIL, RAILGATE']
        ];

        // Standard departure schedule per day
        $trip_schedule_templates = [
            // Morning departures
            ['bus_id' => 1, 'dep' => '07:30:00', 'arr' => '13:00:00', 'fare_type' => 'ac_eco'],
            ['bus_id' => 2, 'dep' => '08:45:00', 'arr' => '14:15:00', 'fare_type' => 'ac_biz'],
            // Afternoon departures
            ['bus_id' => 4, 'dep' => '14:00:00', 'arr' => '19:30:00', 'fare_type' => 'non_ac'],
            ['bus_id' => 1, 'dep' => '16:30:00', 'arr' => '21:45:00', 'fare_type' => 'ac_eco'],
            // Night departures
            ['bus_id' => 3, 'dep' => '21:30:00', 'arr' => '06:00:00', 'fare_type' => 'ac_biz'],
            ['bus_id' => 6, 'dep' => '22:45:00', 'arr' => '05:30:00', 'fare_type' => 'non_ac']
        ];

        $check_trip_stmt = $pdo->prepare("SELECT trip_id FROM trips WHERE route_id = ? AND journey_date = ? AND departure_time = ?");
        $insert_trip_stmt = $pdo->prepare("
            INSERT INTO trips (bus_id, route_id, journey_date, departure_time, arrival_time, fare, status, boarding_points, dropping_points)
            VALUES (?, ?, ?, ?, ?, ?, 'Scheduled', ?, ?)
        ");

        $seat_check_stmt = $pdo->prepare("SELECT COUNT(*) FROM booking_seats WHERE trip_id = ?");
        $booking_insert_stmt = $pdo->prepare("
            INSERT INTO bookings (user_id, trip_id, pnr, passenger_name, passenger_phone, passenger_email, boarding_point, seats_booked, total_amount, payment_method, booking_status)
            VALUES (2, ?, ?, ?, '01811000000', 'passenger@travel69.com', ?, ?, ?, 'Pay at Counter', 'Confirmed')
        ");
        $seat_insert_stmt = $pdo->prepare("INSERT INTO booking_seats (booking_id, trip_id, seat_number, price) VALUES (?, ?, ?, ?)");

        foreach ($target_dates as $date_val) {
            foreach ($core_routes as $cr) {
                $from_c = $cr[0];
                $to_c   = $cr[1];
                $key = strtolower(trim($from_c)) . '_' . strtolower(trim($to_c));
                if (!isset($routes_map[$key])) continue;
                $route_id = $routes_map[$key];

                $fare_ac_eco = (float)$cr[2];
                $fare_ac_biz = (float)$cr[3];
                $fare_non_ac = (float)$cr[4];
                $dropping_pt = $cr[5];
                $boarding_pt = $cr[6];

                foreach ($trip_schedule_templates as $tpl) {
                    $dep_time = $tpl['dep'];
                    $arr_time = $tpl['arr'];
                    $bus_id   = $tpl['bus_id'];

                    if ($tpl['fare_type'] === 'ac_biz') {
                        $trip_fare = $fare_ac_biz;
                    } elseif ($tpl['fare_type'] === 'non_ac') {
                        $trip_fare = $fare_non_ac;
                    } else {
                        $trip_fare = $fare_ac_eco;
                    }

                    $check_trip_stmt->execute([$route_id, $date_val, $dep_time]);
                    $existing_trip_id = $check_trip_stmt->fetchColumn();

                    $trip_id_to_use = null;
                    if (!$existing_trip_id) {
                        $insert_trip_stmt->execute([
                            $bus_id,
                            $route_id,
                            $date_val,
                            $dep_time,
                            $arr_time,
                            $trip_fare,
                            $boarding_pt,
                            $dropping_pt
                        ]);
                        $trip_id_to_use = (int)$pdo->lastInsertId();
                    } else {
                        $trip_id_to_use = (int)$existing_trip_id;
                    }

                    // Seed 2-3 sample booked seats so seat map looks authentic
                    if ($trip_id_to_use) {
                        $seat_check_stmt->execute([$trip_id_to_use]);
                        if ((int)$seat_check_stmt->fetchColumn() === 0) {
                            $sample_pnr = 'T69-' . strtoupper(substr(md5($trip_id_to_use . $date_val), 0, 6));
                            $sample_seats = ['A1', 'A2'];
                            $sample_total = $trip_fare * count($sample_seats);

                            $booking_insert_stmt->execute([
                                $trip_id_to_use,
                                $sample_pnr,
                                'Verified Passenger',
                                'Central Counter',
                                implode(', ', $sample_seats),
                                $sample_total
                            ]);
                            $b_id = (int)$pdo->lastInsertId();
                            foreach ($sample_seats as $s_no) {
                                $seat_insert_stmt->execute([$b_id, $trip_id_to_use, $s_no, $trip_fare]);
                            }
                        }
                    }
                }
            }
        }

        // 6. Ensure Showcase PNRs Exist for Demo Presentation
        $showcase_pnrs = [
            [
                'pnr' => 'T69-SHOWCASE-28',
                'name' => 'Tanvir Ahmed (Demo)',
                'phone' => '01711223344',
                'email' => 'tanvir@student.edu',
                'route_from' => 'Dhaka',
                'route_to' => 'Jessore',
                'date' => '2026-11-28',
                'dep_time' => '07:30:00',
                'seats' => 'B1, B2',
                'amount' => 2100.00
            ],
            [
                'pnr' => 'T69-COX-28',
                'name' => 'Demo Passenger',
                'phone' => '01811000000',
                'email' => 'user@travel69.com',
                'route_from' => 'Dhaka',
                'route_to' => 'Cox\'s Bazar',
                'date' => '2026-11-28',
                'dep_time' => '21:30:00',
                'seats' => 'A1',
                'amount' => 2200.00
            ]
        ];

        $chk_pnr_stmt = $pdo->prepare("SELECT booking_id FROM bookings WHERE pnr = ?");
        $find_trip_stmt = $pdo->prepare("
            SELECT t.trip_id, t.fare 
            FROM trips t
            JOIN routes r ON t.route_id = r.route_id
            WHERE r.from_city = ? AND r.to_city = ? AND t.journey_date = ? AND t.departure_time = ?
            LIMIT 1
        ");

        foreach ($showcase_pnrs as $sp) {
            $chk_pnr_stmt->execute([$sp['pnr']]);
            if (!$chk_pnr_stmt->fetch()) {
                $find_trip_stmt->execute([$sp['route_from'], $sp['route_to'], $sp['date'], $sp['dep_time']]);
                $matched_trip = $find_trip_stmt->fetch();
                if ($matched_trip) {
                    $m_trip_id = (int)$matched_trip['trip_id'];
                    $seats_arr = array_map('trim', explode(',', $sp['seats']));
                    $b_stmt = $pdo->prepare("
                        INSERT INTO bookings (user_id, trip_id, pnr, passenger_name, passenger_phone, passenger_email, boarding_point, seats_booked, total_amount, payment_method, booking_status)
                        VALUES (2, ?, ?, ?, ?, ?, 'Main Counter', ?, ?, 'Pay at Counter', 'Confirmed')
                    ");
                    $b_stmt->execute([
                        $m_trip_id,
                        $sp['pnr'],
                        $sp['name'],
                        $sp['phone'],
                        $sp['email'],
                        $sp['seats'],
                        $sp['amount']
                    ]);
                    $nb_id = (int)$pdo->lastInsertId();
                    foreach ($seats_arr as $sn) {
                        try {
                            $seat_insert_stmt->execute([$nb_id, $m_trip_id, $sn, $matched_trip['fare']]);
                        } catch (Exception $e) {
                            // ignore seat conflict
                        }
                    }
                }
            }
        }

        return true;
    } catch (Exception $e) {
        error_log("Seed Showcase Data error: " . $e->getMessage());
        return false;
    }
}

/**
 * Fallback Fail-Safe: Automatically generates trips for any custom searched route & date
 * if none exist yet. Guarantees the presentation NEVER shows an empty result.
 */
function auto_generate_demo_trips_if_empty(PDO $pdo, $from_city, $to_city, $journey_date) {
    if (empty($from_city) || empty($to_city) || empty($journey_date)) {
        return;
    }

    try {
        // Find route
        $r_stmt = $pdo->prepare("SELECT route_id FROM routes WHERE from_city = ? AND to_city = ? LIMIT 1");
        $r_stmt->execute([$from_city, $to_city]);
        $route = $r_stmt->fetch();

        $route_id = $route ? (int)$route['route_id'] : null;

        // If route doesn't exist, create it
        if (!$route_id) {
            $in_r = $pdo->prepare("
                INSERT INTO routes (from_city, to_city, distance, estimated_duration, via_route)
                VALUES (?, ?, '220 km', '4 hrs 30 mins', 'Via National Highway Expressway')
            ");
            $in_r->execute([$from_city, $to_city]);
            $route_id = (int)$pdo->lastInsertId();
        }

        // Check if trips exist for this route and date
        $chk = $pdo->prepare("SELECT COUNT(*) FROM trips WHERE route_id = ? AND journey_date = ?");
        $chk->execute([$route_id, $journey_date]);
        $count = (int)$chk->fetchColumn();

        if ($count > 0) {
            return; // Already has trips
        }

        // Insert 4 realistic trips for this route & date
        $sample_trips = [
            ['bus_id' => 1, 'dep' => '07:30:00', 'arr' => '12:30:00', 'fare' => 1050.00, 'b' => 'Main Terminal, City Counter', 'd' => 'Central Bus Stand'],
            ['bus_id' => 2, 'dep' => '14:00:00', 'arr' => '19:00:00', 'fare' => 1350.00, 'b' => 'VIP Counter, Arambagh', 'd' => 'City Center'],
            ['bus_id' => 4, 'dep' => '18:30:00', 'arr' => '23:30:00', 'fare' => 750.00,  'b' => 'Gabtoli Terminal', 'd' => 'Main Bus Stand'],
            ['bus_id' => 3, 'dep' => '22:30:00', 'arr' => '06:00:00', 'fare' => 1750.00, 'b' => 'Sayedabad, Abdullahpur', 'd' => 'Terminal Point']
        ];

        $ins = $pdo->prepare("
            INSERT INTO trips (bus_id, route_id, journey_date, departure_time, arrival_time, fare, status, boarding_points, dropping_points)
            VALUES (?, ?, ?, ?, ?, ?, 'Scheduled', ?, ?)
        ");

        $booking_stmt = $pdo->prepare("
            INSERT INTO bookings (user_id, trip_id, pnr, passenger_name, passenger_phone, passenger_email, boarding_point, seats_booked, total_amount, payment_method, booking_status)
            VALUES (2, ?, ?, 'Demo Passenger', '01811000000', 'user@travel69.com', 'Main Terminal', 'A1, A2', ?, 'Pay at Counter', 'Confirmed')
        ");
        $seat_stmt = $pdo->prepare("INSERT INTO booking_seats (booking_id, trip_id, seat_number, price) VALUES (?, ?, ?, ?)");

        foreach ($sample_trips as $st) {
            $ins->execute([
                $st['bus_id'],
                $route_id,
                $journey_date,
                $st['dep'],
                $st['arr'],
                $st['fare'],
                $st['b'],
                $st['d']
            ]);
            $new_trip_id = (int)$pdo->lastInsertId();

            // Pre-reserve 2 seats
            $demo_pnr = 'T69-' . strtoupper(substr(md5($new_trip_id . $journey_date), 0, 6));
            $booking_stmt->execute([$new_trip_id, $demo_pnr, $st['fare'] * 2]);
            $b_id = (int)$pdo->lastInsertId();
            $seat_stmt->execute([$b_id, $new_trip_id, 'A1', $st['fare']]);
            $seat_stmt->execute([$b_id, $new_trip_id, 'A2', $st['fare']]);
        }
    } catch (Exception $e) {
        error_log("auto_generate_demo_trips_if_empty error: " . $e->getMessage());
    }
}
