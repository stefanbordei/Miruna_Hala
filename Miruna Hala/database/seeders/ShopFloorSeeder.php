<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Machine;
use App\Models\Material;
use App\Models\Order;
use App\Models\Operation;
use App\Models\Worker;
use Illuminate\Database\Seeder;

class ShopFloorSeeder extends Seeder
{
    public function run(): void
    {
        // === MACHINES (your actual equipment) ===

        // 2 Industrial Cutters
        Machine::create(['name' => 'Debitează Industrială #1', 'type' => 'industrial_cutter', 'location' => 'Zona Debitare']);
        Machine::create(['name' => 'Debitează Industrială #2', 'type' => 'industrial_cutter', 'location' => 'Zona Debitare']);

        // Șpalt Valț
        Machine::create(['name' => 'Șpalt Valț', 'type' => 'spalt_roll', 'location' => 'Zona Formare']);

        // Bit Valț
        Machine::create(['name' => 'Bit Valț', 'type' => 'bit_roll', 'location' => 'Zona Formare']);

        // CNC Plasma / Oxi-gaz
        Machine::create(['name' => 'CNC Plasmă Oxi-Gaz', 'type' => 'plasma_cnc', 'location' => 'Zona CNC']);

        // Welding stations (multiple)
        for ($i = 1; $i <= 8; $i++) {
            Machine::create(['name' => "Post Sudură #$i", 'type' => 'welding_station', 'location' => 'Zona Sudură']);
        }

        // 4 Lathes (4-6m)
        Machine::create(['name' => 'Strung 4m #1', 'type' => 'lathe', 'location' => 'Zona Strunguri', 'notes' => 'Strung 4 metri']);
        Machine::create(['name' => 'Strung 4m #2', 'type' => 'lathe', 'location' => 'Zona Strunguri', 'notes' => 'Strung 4 metri']);
        Machine::create(['name' => 'Strung 6m #1', 'type' => 'lathe', 'location' => 'Zona Strunguri', 'notes' => 'Strung 6 metri']);
        Machine::create(['name' => 'Strung 6m #2', 'type' => 'lathe', 'location' => 'Zona Strunguri', 'notes' => 'Strung 6 metri']);

        // CNC Cutter with multiple heads
        Machine::create(['name' => 'CNC Debitare Multi-Cap', 'type' => 'cnc_cutter', 'location' => 'Zona CNC', 'notes' => 'Mai multe capete de tăiere']);

        // Metal sharpening station
        Machine::create(['name' => 'Stație Ascuțire Metal', 'type' => 'grinder', 'location' => 'Zona Finisare']);

        // Polishing machine
        Machine::create(['name' => 'Mașină Polisat', 'type' => 'polisher', 'location' => 'Zona Finisare']);

        // Abkant (press brake)
        Machine::create(['name' => 'Abkant', 'type' => 'abkant', 'location' => 'Zona Formare']);

        // 2 Guillotines
        Machine::create(['name' => 'Ghilotină #1', 'type' => 'guillotine', 'location' => 'Zona Debitare']);
        Machine::create(['name' => 'Ghilotină #2', 'type' => 'guillotine', 'location' => 'Zona Debitare']);

        // === SAMPLE MATERIALS ===

        // Steel
        Material::create(['name' => 'Tablă Oțel S235 2mm', 'type' => 'steel', 'grade' => 'S235', 'form' => 'sheet', 'thickness' => 2, 'width' => 1500, 'length' => 3000, 'quantity' => 20, 'unit' => 'buc', 'min_stock' => 5]);
        Material::create(['name' => 'Tablă Oțel S235 4mm', 'type' => 'steel', 'grade' => 'S235', 'form' => 'sheet', 'thickness' => 4, 'width' => 1500, 'length' => 3000, 'quantity' => 15, 'unit' => 'buc', 'min_stock' => 3]);
        Material::create(['name' => 'Tablă Oțel S235 6mm', 'type' => 'steel', 'grade' => 'S235', 'form' => 'sheet', 'thickness' => 6, 'width' => 1500, 'length' => 3000, 'quantity' => 10, 'unit' => 'buc', 'min_stock' => 3]);
        Material::create(['name' => 'Tablă Oțel S235 10mm', 'type' => 'steel', 'grade' => 'S235', 'form' => 'sheet', 'thickness' => 10, 'width' => 2000, 'length' => 6000, 'quantity' => 8, 'unit' => 'buc', 'min_stock' => 2]);
        Material::create(['name' => 'Bară Oțel Rotundă Ø50', 'type' => 'steel', 'grade' => 'S235', 'form' => 'bar', 'thickness' => 50, 'length' => 6000, 'quantity' => 12, 'unit' => 'buc', 'min_stock' => 3]);

        // Stainless Steel
        Material::create(['name' => 'Tablă Inox AISI 304 2mm', 'type' => 'stainless_steel', 'grade' => 'AISI 304', 'form' => 'sheet', 'thickness' => 2, 'width' => 1250, 'length' => 2500, 'quantity' => 10, 'unit' => 'buc', 'min_stock' => 3]);
        Material::create(['name' => 'Tablă Inox AISI 304 3mm', 'type' => 'stainless_steel', 'grade' => 'AISI 304', 'form' => 'sheet', 'thickness' => 3, 'width' => 1250, 'length' => 2500, 'quantity' => 6, 'unit' => 'buc', 'min_stock' => 2]);
        Material::create(['name' => 'Țeavă Inox Ø60x3mm', 'type' => 'stainless_steel', 'grade' => 'AISI 304', 'form' => 'tube', 'thickness' => 3, 'width' => 60, 'length' => 6000, 'quantity' => 15, 'unit' => 'buc', 'min_stock' => 4]);

        // Aluminum
        Material::create(['name' => 'Tablă Aluminiu 2mm', 'type' => 'aluminum', 'grade' => 'AL 5052', 'form' => 'sheet', 'thickness' => 2, 'width' => 1250, 'length' => 2500, 'quantity' => 8, 'unit' => 'buc', 'min_stock' => 2]);
        Material::create(['name' => 'Profil Aluminiu L 50x50x5', 'type' => 'aluminum', 'grade' => 'AL 6060', 'form' => 'profile', 'thickness' => 5, 'width' => 50, 'length' => 6000, 'quantity' => 20, 'unit' => 'buc', 'min_stock' => 5]);

        // Corten
        Material::create(['name' => 'Tablă Corten A 3mm', 'type' => 'corten', 'grade' => 'Corten A', 'form' => 'sheet', 'thickness' => 3, 'width' => 1500, 'length' => 3000, 'quantity' => 5, 'unit' => 'buc', 'min_stock' => 2]);
        Material::create(['name' => 'Tablă Corten A 5mm', 'type' => 'corten', 'grade' => 'Corten A', 'form' => 'sheet', 'thickness' => 5, 'width' => 1500, 'length' => 3000, 'quantity' => 3, 'unit' => 'buc', 'min_stock' => 1]);

        // Hardox
        Material::create(['name' => 'Tablă Hardox 450 8mm', 'type' => 'hardox', 'grade' => 'Hardox 450', 'form' => 'plate', 'thickness' => 8, 'width' => 2000, 'length' => 6000, 'quantity' => 4, 'unit' => 'buc', 'min_stock' => 1]);
        Material::create(['name' => 'Tablă Hardox 450 12mm', 'type' => 'hardox', 'grade' => 'Hardox 450', 'form' => 'plate', 'thickness' => 12, 'width' => 2000, 'length' => 6000, 'quantity' => 3, 'unit' => 'buc', 'min_stock' => 1]);
        Material::create(['name' => 'Tablă Hardox 500 10mm', 'type' => 'hardox', 'grade' => 'Hardox 500', 'form' => 'plate', 'thickness' => 10, 'width' => 2000, 'length' => 6000, 'quantity' => 2, 'unit' => 'buc', 'min_stock' => 1]);

        // === SAMPLE WORKERS ===

        Worker::create(['name' => 'Ion Popescu', 'specialization' => 'welder', 'phone' => '0721000001']);
        Worker::create(['name' => 'Vasile Ionescu', 'specialization' => 'welder', 'phone' => '0721000002']);
        Worker::create(['name' => 'Gheorghe Marin', 'specialization' => 'welder', 'phone' => '0721000003']);
        Worker::create(['name' => 'Dumitru Stan', 'specialization' => 'welder', 'phone' => '0721000004']);
        Worker::create(['name' => 'Adrian Popa', 'specialization' => 'cnc_operator', 'phone' => '0721000005']);
        Worker::create(['name' => 'Marian Dumitrescu', 'specialization' => 'cnc_operator', 'phone' => '0721000006']);
        Worker::create(['name' => 'Florin Radu', 'specialization' => 'lathe_operator', 'phone' => '0721000007']);
        Worker::create(['name' => 'Nicolae Stoica', 'specialization' => 'lathe_operator', 'phone' => '0721000008']);
        Worker::create(['name' => 'Constantin Barbu', 'specialization' => 'lathe_operator', 'phone' => '0721000009']);
        Worker::create(['name' => 'Mihai Dragomir', 'specialization' => 'milling_operator', 'phone' => '0721000010']);
        Worker::create(['name' => 'Cristian Neagu', 'specialization' => 'milling_operator', 'phone' => '0721000011']);
        Worker::create(['name' => 'Daniel Preda', 'specialization' => 'polisher', 'phone' => '0721000012']);
        Worker::create(['name' => 'Sorin Matei', 'specialization' => 'assembler', 'phone' => '0721000013']);
        Worker::create(['name' => 'Andrei Ciobanu', 'specialization' => 'unqualified', 'phone' => '0721000014']);
        Worker::create(['name' => 'Bogdan Nistor', 'specialization' => 'unqualified', 'phone' => '0721000015']);
        Worker::create(['name' => 'Liviu Serban', 'specialization' => 'unqualified', 'phone' => '0721000016']);
        Worker::create(['name' => 'Viorel Tudor', 'specialization' => 'welder', 'phone' => '0721000017']);
        Worker::create(['name' => 'Romeo Lungu', 'specialization' => 'cnc_operator', 'phone' => '0721000018']);

        // === SAMPLE CLIENTS ===

        $client1 = Client::create([
            'company_name' => 'SC MetalConstruct SRL',
            'contact_person' => 'Marius Gheorghiu',
            'phone' => '0722333444',
            'email' => 'contact@metalconstruct.ro',
            'cui' => 'RO12345678',
            'reg_com' => 'J40/1234/2015',
            'address' => 'Str. Industriei 45, București',
            'bank_name' => 'BCR',
            'iban' => 'RO49RNCB0074029438290001',
        ]);

        $client2 = Client::create([
            'company_name' => 'Primăria Sector 3',
            'contact_person' => 'Elena Vasile',
            'phone' => '0213334455',
            'email' => 'achizitii@primarie3.ro',
            'address' => 'Calea Dudești 191, București',
        ]);

        $client3 = Client::create([
            'company_name' => 'Agro Mecanica SA',
            'contact_person' => 'Dragoș Mihai',
            'phone' => '0744555666',
            'email' => 'comenzi@agromecanica.ro',
            'cui' => 'RO87654321',
            'reg_com' => 'J12/567/2010',
            'address' => 'Șos. Berceni 104, Vidra',
            'bank_name' => 'BRD',
            'iban' => 'RO93BRDE445SV00123456',
        ]);

        $client4 = Client::create([
            'company_name' => 'SC InoxDesign SRL',
            'contact_person' => 'Ana Popescu',
            'phone' => '0755777888',
            'email' => 'ana@inoxdesign.ro',
            'cui' => 'RO11223344',
            'address' => 'Bd. Timișoara 35, București',
        ]);

        Client::create([
            'company_name' => 'Construct Metal Expert SRL',
            'contact_person' => 'Vlad Ionescu',
            'phone' => '0733111222',
            'cui' => 'RO99887766',
            'address' => 'Str. Metalurgiei 12, Buzău',
        ]);

        // === SAMPLE ORDERS WITH OPERATIONS ===

        $order1 = Order::create([
            'order_number' => 'MH-2603-001',
            'client_id' => $client1->id,
            'client_name' => 'SC MetalConstruct SRL',
            'description' => 'Fabricare 4 cupe excavator din Hardox 450 - 8mm, sudură + debitare plasmă',
            'status' => 'in_progress',
            'priority' => 'high',
            'deadline' => now()->addDays(5),
            'estimated_hours' => 40,
            'quoted_price' => 12500,
        ]);

        Operation::create(['order_id' => $order1->id, 'name' => 'Debitare piese cupă', 'operation_type' => 'plasma_cut', 'worker_id' => 5, 'machine_id' => 5, 'sort_order' => 1, 'status' => 'done', 'estimated_hours' => 4, 'queue_position' => 10]);
        Operation::create(['order_id' => $order1->id, 'name' => 'Îndoire laterale cupă', 'operation_type' => 'bend', 'worker_id' => 1, 'machine_id' => 20, 'sort_order' => 2, 'status' => 'in_progress', 'estimated_hours' => 6, 'started_at' => now(), 'queue_position' => 10]);
        Operation::create(['order_id' => $order1->id, 'name' => 'Sudură ansamblu cupă', 'operation_type' => 'weld', 'worker_id' => 2, 'machine_id' => 6, 'sort_order' => 3, 'status' => 'waiting', 'estimated_hours' => 12, 'queue_position' => 10]);
        Operation::create(['order_id' => $order1->id, 'name' => 'Montaj dinți excavator', 'operation_type' => 'assemble', 'worker_id' => 13, 'machine_id' => null, 'sort_order' => 4, 'status' => 'waiting', 'estimated_hours' => 3]);
        Operation::create(['order_id' => $order1->id, 'name' => 'Polisare finală', 'operation_type' => 'polish', 'worker_id' => 12, 'machine_id' => 19, 'sort_order' => 5, 'status' => 'waiting', 'estimated_hours' => 2, 'queue_position' => 10]);

        $order2 = Order::create([
            'order_number' => 'MH-2603-002',
            'client_id' => $client2->id,
            'client_name' => 'Primăria Sector 3',
            'description' => 'Gard decorativ Corten 15m lungime, panouri decupate CNC, stâlpi din țeavă rectangulară',
            'status' => 'in_progress',
            'priority' => 'normal',
            'deadline' => now()->addDays(12),
            'estimated_hours' => 60,
            'quoted_price' => 28000,
        ]);

        Operation::create(['order_id' => $order2->id, 'name' => 'Debitare CNC panouri gard', 'operation_type' => 'plasma_cut', 'worker_id' => 5, 'machine_id' => 5, 'sort_order' => 1, 'status' => 'in_progress', 'estimated_hours' => 8, 'started_at' => now(), 'queue_position' => 20]);
        Operation::create(['order_id' => $order2->id, 'name' => 'Debitare stâlpi ghilotină', 'operation_type' => 'guillotine_cut', 'worker_id' => 6, 'machine_id' => 21, 'sort_order' => 2, 'status' => 'waiting', 'estimated_hours' => 3, 'queue_position' => 10]);
        Operation::create(['order_id' => $order2->id, 'name' => 'Sudură cadre panouri', 'operation_type' => 'weld', 'worker_id' => 3, 'machine_id' => 7, 'sort_order' => 3, 'status' => 'waiting', 'estimated_hours' => 16, 'queue_position' => 10]);
        Operation::create(['order_id' => $order2->id, 'name' => 'Montaj final panouri + stâlpi', 'operation_type' => 'assemble', 'worker_id' => 13, 'machine_id' => null, 'sort_order' => 4, 'status' => 'waiting', 'estimated_hours' => 6]);

        $order3 = Order::create([
            'order_number' => 'MH-2603-003',
            'client_id' => $client3->id,
            'client_name' => 'Agro Mecanica SA',
            'description' => 'Reparație arbore principal combină — strunjire + rectificare',
            'status' => 'waiting',
            'priority' => 'urgent',
            'deadline' => now()->addDays(3),
            'estimated_hours' => 16,
            'quoted_price' => 4500,
        ]);

        Operation::create(['order_id' => $order3->id, 'name' => 'Strunjire arbore Ø120x4200mm', 'operation_type' => 'turn', 'worker_id' => 7, 'machine_id' => 15, 'sort_order' => 1, 'status' => 'waiting', 'estimated_hours' => 10, 'queue_position' => 10]);
        Operation::create(['order_id' => $order3->id, 'name' => 'Rectificare suprafețe', 'operation_type' => 'grind', 'worker_id' => 12, 'machine_id' => 18, 'sort_order' => 2, 'status' => 'waiting', 'estimated_hours' => 4, 'queue_position' => 10]);
        Operation::create(['order_id' => $order3->id, 'name' => 'Control calitate final', 'operation_type' => 'qc', 'worker_id' => null, 'machine_id' => null, 'sort_order' => 3, 'status' => 'waiting', 'estimated_hours' => 2]);
    }
}
