<?php

function sample_users()
{
    return [
        [
            'id' => 1,
            'name' => 'Dormis Admin',
            'email' => 'admin@dormis.test',
            'role' => 'admin',
            'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
        ],
        [
            'id' => 2,
            'name' => 'Yuan Kester',
            'email' => 'boarder@dormis.test',
            'role' => 'boarder',
            'boarder_id' => 201,
            'password_hash' => password_hash('boarder123', PASSWORD_DEFAULT),
        ],
    ];
}

function sample_rooms()
{
    return [
        ['number' => 'A-101', 'type' => 'Standard Shared', 'capacity' => 4, 'occupied' => 3, 'rate' => 4500, 'status' => 'Available'],
        ['number' => 'A-102', 'type' => 'Standard Shared', 'capacity' => 4, 'occupied' => 4, 'rate' => 4500, 'status' => 'Full'],
        ['number' => 'B-204', 'type' => 'Premium Shared', 'capacity' => 3, 'occupied' => 2, 'rate' => 5600, 'status' => 'Available'],
        ['number' => 'C-301', 'type' => 'Solo Room', 'capacity' => 1, 'occupied' => 1, 'rate' => 8500, 'status' => 'Full'],
        ['number' => 'D-110', 'type' => 'Maintenance Hold', 'capacity' => 2, 'occupied' => 0, 'rate' => 5000, 'status' => 'Unavailable'],
    ];
}

function sample_boarders()
{
    return [
        [
            'id' => 201,
            'name' => 'Yuan Kester',
            'email' => 'boarder@dormis.test',
            'phone' => '0917 502 1140',
            'room' => 'B-204',
            'move_in' => '2026-06-01',
            'guardian' => 'Maria Evangelista',
            'emergency_phone' => '0918 330 7712',
            'status' => 'Active',
        ],
        [
            'id' => 202,
            'name' => 'James Robertson',
            'email' => 'james@dormis.test',
            'phone' => '0920 114 9090',
            'room' => 'A-101',
            'move_in' => '2026-06-10',
            'guardian' => 'Robert Serna',
            'emergency_phone' => '0916 772 1180',
            'status' => 'Active',
        ],
        [
            'id' => 203,
            'name' => 'Mika Santos',
            'email' => 'mika@dormis.test',
            'phone' => '0915 678 2200',
            'room' => 'A-102',
            'move_in' => '2026-05-18',
            'guardian' => 'Liza Santos',
            'emergency_phone' => '0917 450 6633',
            'status' => 'Active',
        ],
        [
            'id' => 204,
            'name' => 'Andrei Cruz',
            'email' => 'andrei@dormis.test',
            'phone' => '0999 441 2210',
            'room' => 'C-301',
            'move_in' => '2026-04-27',
            'guardian' => 'Tomas Cruz',
            'emergency_phone' => '0922 881 5541',
            'status' => 'Active',
        ],
    ];
}

function sample_bills()
{
    return [
        ['id' => 'BILL-2607-001', 'boarder_id' => 201, 'boarder' => 'Yuan Kester', 'room' => 'B-204', 'period' => 'July 2026', 'rent' => 5600, 'utilities' => 850, 'due_date' => '2026-07-15', 'status' => 'Unpaid'],
        ['id' => 'BILL-2607-002', 'boarder_id' => 202, 'boarder' => 'James Robertson', 'room' => 'A-101', 'period' => 'July 2026', 'rent' => 4500, 'utilities' => 740, 'due_date' => '2026-07-15', 'status' => 'Paid'],
        ['id' => 'BILL-2607-003', 'boarder_id' => 203, 'boarder' => 'Mika Santos', 'room' => 'A-102', 'period' => 'July 2026', 'rent' => 4500, 'utilities' => 690, 'due_date' => '2026-07-15', 'status' => 'Overdue'],
        ['id' => 'BILL-2606-001', 'boarder_id' => 201, 'boarder' => 'Yuan Kester', 'room' => 'B-204', 'period' => 'June 2026', 'rent' => 5600, 'utilities' => 805, 'due_date' => '2026-06-15', 'status' => 'Paid'],
    ];
}

function sample_maintenance_requests()
{
    return [
        ['id' => 'REQ-1042', 'boarder_id' => 201, 'boarder' => 'Yuan Kester', 'room' => 'B-204', 'category' => 'Plumbing', 'title' => 'Sink drains slowly', 'date' => '2026-07-02', 'priority' => 'Normal', 'status' => 'In Progress'],
        ['id' => 'REQ-1041', 'boarder_id' => 202, 'boarder' => 'James Robertson', 'room' => 'A-101', 'category' => 'Electrical', 'title' => 'Outlet near desk is loose', 'date' => '2026-07-01', 'priority' => 'High', 'status' => 'Pending'],
        ['id' => 'REQ-1037', 'boarder_id' => 203, 'boarder' => 'Mika Santos', 'room' => 'A-102', 'category' => 'Furniture', 'title' => 'Cabinet hinge replacement', 'date' => '2026-06-28', 'priority' => 'Low', 'status' => 'Resolved'],
        ['id' => 'REQ-1034', 'boarder_id' => 201, 'boarder' => 'Yuan Kester', 'room' => 'B-204', 'category' => 'Internet', 'title' => 'Weak Wi-Fi signal', 'date' => '2026-06-24', 'priority' => 'Normal', 'status' => 'Resolved'],
    ];
}

function sample_current_boarder($boarderId)
{
    foreach (sample_boarders() as $boarder) {
        if ((int) $boarder['id'] === (int) $boarderId) {
            return $boarder;
        }
    }

    return sample_boarders()[0];
}

