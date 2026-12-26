<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\Maintenance;
use App\Models\MaintenancePart;
use App\Models\Part;
use App\Models\PartStockIn;
use App\Models\PartStockOut;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleType;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use RuntimeException;

/** Demo data of the old application (database/fleet_manage.sql), with its errors corrected. */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // The demo accounts have well-known passwords.
        if (app()->isProduction()) {
            throw new RuntimeException('Demo data may not be loaded in production.');
        }

        $this->insert(User::class, ['id', 'name', 'email', 'password', 'role'], [
            [13, 'nasim', 'nasim@email.com', '12345', 'admin'],
            [14, 'bijoy', 'bijoy@email.com', '12345', 'admin'],
            [15, 'habib', 'habib@email.com', '12345', 'admin'],
            [16, 'sifat', 'sifat@email.com', '12345', 'admin'],
            [17, 'Manjur', 'manjur@email.com', '12345678', 'driver'],
            [18, 'Mehedi', 'mehedi@email.com', '12345678', 'driver'],
            [19, 'Pavel', 'pavel@email.com', '12345678', 'driver'],
            [20, 'Rofiq', 'rofiq@email.com', '12345678', 'driver'],
            [21, 'Alamin', 'alamin@email.com', '12345678', 'driver'],
            [22, 'Reza', 'reza@email.com', '12345678', 'driver'],
            [23, 'Sifat', 'sifat.driver@email.com', '12345678', 'driver'],
            [24, 'Mahmud', 'mahmud@email.com', '12345678', 'customer'],
            [25, 'Ashraf', 'ashraf@email.com', '12345678', 'customer'],
            [26, 'Masud', 'masud@email.com', '12345678', 'driver'],
            [27, 'Tauhid Ahmad', 'super@email.com', '12345678', 'driver'],
            [28, 'Ahmad', 'ahmad@email.com', '12345678', 'driver'],
        ]);

        $this->insert(VehicleType::class, ['id', 'title'], [
            [1, 'SUV'],
            [2, 'Sedan'],
            [3, 'Coupe'],
            [4, 'Convertible'],
            [5, 'Van'],
            [6, 'Limousine'],
            [7, 'Minivan'],
            [8, 'Sportscar'],
        ]);

        // The old photo and document names were random letters, so they are left out.
        $this->insert(Vehicle::class, ['id', 'vehicle_type_id', 'name', 'registration_no', 'model', 'chassis_no', 'manufacturer', 'color', 'expire_date'], [
            [1, 1, 'Mahindra Thar', '42345', '2011', '23452', 'Mahindra', 'Silver', '2028-05-03'],
            [2, 2, 'Toyota Corolla', '23452', '2020', '34563', 'Toyota', 'White', '2028-05-18'],
            [3, 3, 'Audi TT', '34563', '2018', '567858', 'Audi', 'Blue', '2027-05-22'],
            [4, 4, 'BMW Z4', '5467745', '2019', '2345252', 'BMW', 'Red', '2031-05-07'],
            [5, 5, 'Ford Transit Connect', '3456346', '2017', '356346', 'Ford', 'Grey', '2025-05-21'],
            [6, 6, 'Lincoln Town Car', '345636', '2019', '34252354', 'Lincoln', 'Cream', '2029-05-05'],
            [7, 7, 'Chrysler Pacifica', '356346', '2019', '678969', 'Chrysler', 'Blue', '2029-05-03'],
            [8, 8, 'Porsche 718 Boxstar', '34563456', '2019', '4567457', 'Porsche', 'Black', '2030-05-09'],
        ]);

        // Drivers 6 to 10 had a login but no driver record; their details are unknown.
        $this->insert(Driver::class, ['id', 'user_id', 'phone', 'age', 'license_no', 'license_expire_date', 'experience', 'joining_date', 'address', 'status'], [
            [1, 17, '01913925893', 29, '24332544', '2028-08-27', 'good', '2022-02-13', 'Zigatola', 'active'],
            [2, 18, '01651398736', 45, '567585678', '2028-08-27', 'bad', '2020-12-09', 'Mohammadpur', 'active'],
            [3, 19, '01711894590', 40, '234252345', '2026-09-21', 'expert', null, 'Uttara', 'inactive'],
            [4, 20, '01987654345', 34, '6789789', '2025-06-30', 'good', '2022-01-09', 'Mirpur', 'inactive'],
            [5, 28, '01811652912', 89, '34446456', '2024-10-10', 'good', '2023-05-03', 'Gulshan', 'inactive'],
            [6, 21, null, null, null, null, null, null, null, 'active'],
            [7, 22, null, null, null, null, null, null, null, 'active'],
            [8, 23, null, null, null, null, null, null, null, 'active'],
            [9, 26, null, null, null, null, null, null, null, 'active'],
            [10, 27, null, null, null, null, null, null, null, 'active'],
        ]);

        // Customers 1 to 5 were linked to admin accounts; they get no login instead.
        $this->insert(Customer::class, ['id', 'user_id', 'name', 'phone', 'email', 'address', 'status'], [
            [1, null, 'Aman', '234525', 'rofiq@email.com', 'Nakhalpara', 'active'],
            [2, null, 'Morshed', '3546356', 'morshed@email.com', 'Mohammadpur', 'active'],
            [3, null, 'Sohel', '01516786543', 'sohel@email.com', 'Katasur', 'active'],
            [4, null, 'Tawhid', '01987452754', 'tawhid@email.com', 'Shankar', 'inactive'],
            [5, null, 'Aslam', '01432678950', 'aslam@email.com', 'Paikpara', 'active'],
            [6, 24, 'Mahmud', '01987365432', 'mahmud@email.com', 'Zigatola', 'active'],
            [7, 25, 'Ashraf', '01218997766', 'ashraf@email.com', 'Mohammadpur', 'inactive'],
        ]);

        $this->insert(Booking::class, ['id', 'customer_id', 'vehicle_id', 'driver_id', 'type', 'start_location', 'end_location', 'start_date', 'end_date', 'approx_km', 'amount', 'status'], [
            [1, 1, 1, 1, 'single', 'Dhaka', 'Comilla', '2023-05-15 21:06:00', '2023-05-17 21:06:00', 456, '34000.00', 'cancelled'],
            [2, 2, 5, 2, 'round', 'Dhaka', 'Gaibandha', '2023-05-17 21:08:00', '2023-05-19 21:08:00', 452, '67000.00', 'completed'],
            [3, 3, 7, 3, 'single', 'Gaibandha', 'Bogra', '2023-05-19 21:08:00', '2023-05-20 21:08:00', 543, '23000.00', 'completed'],
            [4, 4, 8, 4, 'round', 'Sirajganj', 'Dhaka', '2023-05-20 21:09:00', '2023-05-21 21:09:00', 980, '98000.00', 'completed'],
            [5, 5, 4, 6, 'single', 'Chittagong', 'Dhaka', '2023-05-22 21:10:00', '2023-05-23 21:10:00', 120, '34000.00', 'yet to start'],
            [6, 6, 3, 7, 'round', 'Dhaka', 'Gopalganj', '2023-05-23 21:12:00', '2023-05-24 21:12:00', 208, '23000.00', 'yet to start'],
            [7, 7, 6, 8, 'round', 'Noakhali', 'Dhaka', '2023-05-29 21:14:00', '2023-05-30 21:14:00', 760, '56000.00', 'yet to start'],
            [8, 6, 7, 3, 'round', 'Chattogram', 'Khulna', '2023-05-17 10:12:00', '2023-05-19 10:12:00', 245, '40000.00', 'on going'],
            [12, 4, 5, 3, 'round', 'Dhaka', 'Sirajganj', '2023-05-25 10:12:00', '2023-05-27 10:12:00', 125, '20000.00', 'yet to start'],
            [13, 6, 8, 4, 'single', 'Jessore', 'Chattogram', '2023-05-25 12:04:00', '2023-05-31 12:04:00', 450, '52000.00', 'on going'],
            [14, 7, 7, 2, 'round', 'Dhaka', 'Barisal', '2023-05-25 12:32:00', '2023-05-26 12:32:00', 450, '45000.00', 'on going'],
        ]);

        // The old dump had maintenances of these vendors, but not the vendors.
        $this->insert(Vendor::class, ['id', 'name'], [
            [1, 'Demo Vendor 1'],
            [2, 'Demo Vendor 2'],
        ]);

        $this->insert(Maintenance::class, ['id', 'vehicle_id', 'vendor_id', 'start_date', 'end_date', 'details', 'cost', 'status'], [
            [2, 1, 1, '2023-03-30', '2023-03-31', 'Battery Servicing', '5000.00', 'completed'],
            [3, 2, 2, '2023-03-29', '2023-03-30', 'Radiator Change', '400.00', 'completed'],
        ]);

        $this->insert(Part::class, ['id', 'name', 'details', 'status'], [
            [1, 'Battery', 'Rahimafrooz IPB-150 IPS Battery ', 'active'],
            [2, 'Radiator', 'Annex Coolant for Motor Vehicle', 'active'],
        ]);

        $this->insert(MaintenancePart::class, ['id', 'maintenance_id', 'part_id', 'qty', 'used_on'], [
            [1, 2, 1, 1, '2023-04-25'],
            [2, 3, 2, 1, '2023-03-24'],
        ]);

        $this->insert(PartStockIn::class, ['id', 'part_id', 'price', 'qty', 'purchase_date'], [
            [3, 1, 5000, 11, '2023-04-03'],
            [4, 2, 400, 10, '2023-03-24'],
        ]);

        $this->insert(PartStockOut::class, ['id', 'part_id', 'qty', 'out_date'], [
            [2, 2, 4, '2023-03-24'],
            [6, 1, 3, '2023-03-26'],
            [8, 2, 5, '2023-03-25'],
            [11, 1, 4, '2023-04-02'],
            [13, 1, 1, '2023-05-03'],
        ]);
    }

    /**
     * @param  class-string<Model>  $model
     * @param  list<string>  $columns
     * @param  list<list<int|string|null>>  $rows
     */
    private function insert(string $model, array $columns, array $rows): void
    {
        foreach ($rows as $row) {
            $model::forceCreate(array_combine($columns, $row));
        }
    }
}
