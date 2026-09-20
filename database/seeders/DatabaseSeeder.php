<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\District;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedDistricts();
        $this->seedCategories();
        $this->seedStaff();
        $this->seedUsers();
        $this->call(NewsSeeder::class);
    }

    private function seedDistricts(): void
    {
        $districts = [
            ['name_bn' => 'ঢাকা', 'name_en' => 'Dhaka', 'division_bn' => 'ঢাকা', 'division_en' => 'Dhaka'],
            ['name_bn' => 'ফরিদপুর', 'name_en' => 'Faridpur', 'division_bn' => 'ঢাকা', 'division_en' => 'Dhaka'],
            ['name_bn' => 'গাজীপুর', 'name_en' => 'Gazipur', 'division_bn' => 'ঢাকা', 'division_en' => 'Dhaka'],
            ['name_bn' => 'গোপালগঞ্জ', 'name_en' => 'Gopalganj', 'division_bn' => 'ঢাকা', 'division_en' => 'Dhaka'],
            ['name_bn' => 'কিশোরগঞ্জ', 'name_en' => 'Kishoreganj', 'division_bn' => 'ঢাকা', 'division_en' => 'Dhaka'],
            ['name_bn' => 'মাদারীপুর', 'name_en' => 'Madaripur', 'division_bn' => 'ঢাকা', 'division_en' => 'Dhaka'],
            ['name_bn' => 'মানিকগঞ্জ', 'name_en' => 'Manikganj', 'division_bn' => 'ঢাকা', 'division_en' => 'Dhaka'],
            ['name_bn' => 'মুন্সীগঞ্জ', 'name_en' => 'Munshiganj', 'division_bn' => 'ঢাকা', 'division_en' => 'Dhaka'],
            ['name_bn' => 'নারায়ণগঞ্জ', 'name_en' => 'Narayanganj', 'division_bn' => 'ঢাকা', 'division_en' => 'Dhaka'],
            ['name_bn' => 'নরসিংদী', 'name_en' => 'Narsingdi', 'division_bn' => 'ঢাকা', 'division_en' => 'Dhaka'],
            ['name_bn' => 'রাজবাড়ী', 'name_en' => 'Rajbari', 'division_bn' => 'ঢাকা', 'division_en' => 'Dhaka'],
            ['name_bn' => 'শরীয়তপুর', 'name_en' => 'Shariatpur', 'division_bn' => 'ঢাকা', 'division_en' => 'Dhaka'],
            ['name_bn' => 'টাঙ্গাইল', 'name_en' => 'Tangail', 'division_bn' => 'ঢাকা', 'division_en' => 'Dhaka'],
            ['name_bn' => 'চট্টগ্রাম', 'name_en' => 'Chattogram', 'division_bn' => 'চট্টগ্রাম', 'division_en' => 'Chattogram'],
            ['name_bn' => 'বান্দরবান', 'name_en' => 'Bandarban', 'division_bn' => 'চট্টগ্রাম', 'division_en' => 'Chattogram'],
            ['name_bn' => 'ব্রাহ্মণবাড়িয়া', 'name_en' => 'Brahmanbaria', 'division_bn' => 'চট্টগ্রাম', 'division_en' => 'Chattogram'],
            ['name_bn' => 'চাঁদপুর', 'name_en' => 'Chandpur', 'division_bn' => 'চট্টগ্রাম', 'division_en' => 'Chattogram'],
            ['name_bn' => 'কক্সবাজার', 'name_en' => "Cox's Bazar", 'division_bn' => 'চট্টগ্রাম', 'division_en' => 'Chattogram'],
            ['name_bn' => 'কুমিল্লা', 'name_en' => 'Cumilla', 'division_bn' => 'চট্টগ্রাম', 'division_en' => 'Chattogram'],
            ['name_bn' => 'ফেনী', 'name_en' => 'Feni', 'division_bn' => 'চট্টগ্রাম', 'division_en' => 'Chattogram'],
            ['name_bn' => 'খাগড়াছড়ি', 'name_en' => 'Khagrachari', 'division_bn' => 'চট্টগ্রাম', 'division_en' => 'Chattogram'],
            ['name_bn' => 'লক্ষ্মীপুর', 'name_en' => 'Lakshmipur', 'division_bn' => 'চট্টগ্রাম', 'division_en' => 'Chattogram'],
            ['name_bn' => 'নোয়াখালী', 'name_en' => 'Noakhali', 'division_bn' => 'চট্টগ্রাম', 'division_en' => 'Chattogram'],
            ['name_bn' => 'রাঙ্গামাটি', 'name_en' => 'Rangamati', 'division_bn' => 'চট্টগ্রাম', 'division_en' => 'Chattogram'],
            ['name_bn' => 'রাজশাহী', 'name_en' => 'Rajshahi', 'division_bn' => 'রাজশাহী', 'division_en' => 'Rajshahi'],
            ['name_bn' => 'বগুড়া', 'name_en' => 'Bogura', 'division_bn' => 'রাজশাহী', 'division_en' => 'Rajshahi'],
            ['name_bn' => 'চাঁপাইনবাবগঞ্জ', 'name_en' => 'Chapainawabganj', 'division_bn' => 'রাজশাহী', 'division_en' => 'Rajshahi'],
            ['name_bn' => 'জয়পুরহাট', 'name_en' => 'Joypurhat', 'division_bn' => 'রাজশাহী', 'division_en' => 'Rajshahi'],
            ['name_bn' => 'নওগাঁ', 'name_en' => 'Naogaon', 'division_bn' => 'রাজশাহী', 'division_en' => 'Rajshahi'],
            ['name_bn' => 'নাটোর', 'name_en' => 'Natore', 'division_bn' => 'রাজশাহী', 'division_en' => 'Rajshahi'],
            ['name_bn' => 'পাবনা', 'name_en' => 'Pabna', 'division_bn' => 'রাজশাহী', 'division_en' => 'Rajshahi'],
            ['name_bn' => 'সিরাজগঞ্জ', 'name_en' => 'Sirajganj', 'division_bn' => 'রাজশাহী', 'division_en' => 'Rajshahi'],
            ['name_bn' => 'খুলনা', 'name_en' => 'Khulna', 'division_bn' => 'খুলনা', 'division_en' => 'Khulna'],
            ['name_bn' => 'বাগেরহাট', 'name_en' => 'Bagerhat', 'division_bn' => 'খুলনা', 'division_en' => 'Khulna'],
            ['name_bn' => 'চুয়াডাঙ্গা', 'name_en' => 'Chuadanga', 'division_bn' => 'খুলনা', 'division_en' => 'Khulna'],
            ['name_bn' => 'যশোর', 'name_en' => 'Jashore', 'division_bn' => 'খুলনা', 'division_en' => 'Khulna'],
            ['name_bn' => 'ঝিনাইদহ', 'name_en' => 'Jhenaidah', 'division_bn' => 'খুলনা', 'division_en' => 'Khulna'],
            ['name_bn' => 'কুষ্টিয়া', 'name_en' => 'Kushtia', 'division_bn' => 'খুলনা', 'division_en' => 'Khulna'],
            ['name_bn' => 'মাগুরা', 'name_en' => 'Magura', 'division_bn' => 'খুলনা', 'division_en' => 'Khulna'],
            ['name_bn' => 'মেহেরপুর', 'name_en' => 'Meherpur', 'division_bn' => 'খুলনা', 'division_en' => 'Khulna'],
            ['name_bn' => 'নড়াইল', 'name_en' => 'Narail', 'division_bn' => 'খুলনা', 'division_en' => 'Khulna'],
            ['name_bn' => 'সাতক্ষীরা', 'name_en' => 'Satkhira', 'division_bn' => 'খুলনা', 'division_en' => 'Khulna'],
            ['name_bn' => 'বরিশাল', 'name_en' => 'Barishal', 'division_bn' => 'বরিশাল', 'division_en' => 'Barishal'],
            ['name_bn' => 'ভোলা', 'name_en' => 'Bhola', 'division_bn' => 'বরিশাল', 'division_en' => 'Barishal'],
            ['name_bn' => 'ঝালকাঠি', 'name_en' => 'Jhalokati', 'division_bn' => 'বরিশাল', 'division_en' => 'Barishal'],
            ['name_bn' => 'পটুয়াখালী', 'name_en' => 'Patuakhali', 'division_bn' => 'বরিশাল', 'division_en' => 'Barishal'],
            ['name_bn' => 'পিরোজপুর', 'name_en' => 'Pirojpur', 'division_bn' => 'বরিশাল', 'division_en' => 'Barishal'],
            ['name_bn' => 'বরগুনা', 'name_en' => 'Barguna', 'division_bn' => 'বরিশাল', 'division_en' => 'Barishal'],
            ['name_bn' => 'সিলেট', 'name_en' => 'Sylhet', 'division_bn' => 'সিলেট', 'division_en' => 'Sylhet'],
            ['name_bn' => 'হবিগঞ্জ', 'name_en' => 'Habiganj', 'division_bn' => 'সিলেট', 'division_en' => 'Sylhet'],
            ['name_bn' => 'মৌলভীবাজার', 'name_en' => 'Moulvibazar', 'division_bn' => 'সিলেট', 'division_en' => 'Sylhet'],
            ['name_bn' => 'সুনামগঞ্জ', 'name_en' => 'Sunamganj', 'division_bn' => 'সিলেট', 'division_en' => 'Sylhet'],
            ['name_bn' => 'রংপুর', 'name_en' => 'Rangpur', 'division_bn' => 'রংপুর', 'division_en' => 'Rangpur'],
            ['name_bn' => 'দিনাজপুর', 'name_en' => 'Dinajpur', 'division_bn' => 'রংপুর', 'division_en' => 'Rangpur'],
            ['name_bn' => 'গাইবান্ধা', 'name_en' => 'Gaibandha', 'division_bn' => 'রংপুর', 'division_en' => 'Rangpur'],
            ['name_bn' => 'কুড়িগ্রাম', 'name_en' => 'Kurigram', 'division_bn' => 'রংপুর', 'division_en' => 'Rangpur'],
            ['name_bn' => 'লালমনিরহাট', 'name_en' => 'Lalmonirhat', 'division_bn' => 'রংপুর', 'division_en' => 'Rangpur'],
            ['name_bn' => 'নীলফামারী', 'name_en' => 'Nilphamari', 'division_bn' => 'রংপুর', 'division_en' => 'Rangpur'],
            ['name_bn' => 'পঞ্চগড়', 'name_en' => 'Panchagarh', 'division_bn' => 'রংপুর', 'division_en' => 'Rangpur'],
            ['name_bn' => 'ঠাকুরগাঁও', 'name_en' => 'Thakurgaon', 'division_bn' => 'রংপুর', 'division_en' => 'Rangpur'],
            ['name_bn' => 'ময়মনসিংহ', 'name_en' => 'Mymensingh', 'division_bn' => 'ময়মনসিংহ', 'division_en' => 'Mymensingh'],
            ['name_bn' => 'জামালপুর', 'name_en' => 'Jamalpur', 'division_bn' => 'ময়মনসিংহ', 'division_en' => 'Mymensingh'],
            ['name_bn' => 'নেত্রকোণা', 'name_en' => 'Netrokona', 'division_bn' => 'ময়মনসিংহ', 'division_en' => 'Mymensingh'],
            ['name_bn' => 'শেরপুর', 'name_en' => 'Sherpur', 'division_bn' => 'ময়মনসিংহ', 'division_en' => 'Mymensingh'],
        ];

        foreach ($districts as $district) {
            District::firstOrCreate(['name_en' => $district['name_en']], $district);
        }

        $this->command->info('64 districts seeded successfully.');
    }

    private function seedCategories(): void
    {
        $categories = [
            ['name_bn' => 'জাতীয়', 'name_en' => 'National', 'slug' => 'national', 'order' => 1],
            ['name_bn' => 'শিক্ষা প্রশাসন', 'name_en' => 'Education Administration', 'slug' => 'education-administration', 'order' => 2],
            ['name_bn' => 'শিক্ষক', 'name_en' => 'Teachers', 'slug' => 'teachers', 'order' => 3],
            ['name_bn' => 'শিক্ষার্থী', 'name_en' => 'Students', 'slug' => 'students', 'order' => 4],
            ['name_bn' => 'বিদ্যালয়', 'name_en' => 'Schools', 'slug' => 'schools', 'order' => 5],
            ['name_bn' => 'পাঠ্যক্রম', 'name_en' => 'Curriculum', 'slug' => 'curriculum', 'order' => 6],
            ['name_bn' => 'পরীক্ষা', 'name_en' => 'Examinations', 'slug' => 'examinations', 'order' => 7],
            ['name_bn' => 'শিক্ষা প্রকল্প', 'name_en' => 'Education Projects', 'slug' => 'education-projects', 'order' => 8],
            ['name_bn' => 'জেলা', 'name_en' => 'District', 'slug' => 'district', 'order' => 9],
            ['name_bn' => 'শিক্ষা অর্থনীতি', 'name_en' => 'Education Economy', 'slug' => 'education-economy', 'order' => 10],
            ['name_bn' => 'প্রযুক্তি', 'name_en' => 'Technology', 'slug' => 'technology', 'order' => 11],
            ['name_bn' => 'বিশেষ প্রতিবেদন', 'name_en' => 'Special Reports', 'slug' => 'special-reports', 'order' => 12],
            ['name_bn' => 'সাক্ষাৎকার', 'name_en' => 'Interviews', 'slug' => 'interviews', 'order' => 13],
            ['name_bn' => 'মতামত', 'name_en' => 'Opinion', 'slug' => 'opinion', 'order' => 14],
            ['name_bn' => 'সাফল্য', 'name_en' => 'Success Stories', 'slug' => 'success-stories', 'order' => 15],
            ['name_bn' => 'শিক্ষা বিশ্ব', 'name_en' => 'Global Education', 'slug' => 'global-education', 'order' => 16],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['slug' => $category['slug']], $category);
        }

        $this->command->info('16 categories seeded successfully.');
    }

    private function seedStaff(): void
    {
        $staffs = [
            ['name_bn' => 'আব্দুর রহিম', 'name_en' => 'Abdur Rahim', 'designation_bn' => 'প্রধান প্রতিবেদক', 'designation_en' => 'Chief Reporter', 'staff_type' => 'reporter', 'email' => 'rahim@penews.com', 'phone' => '01711111111', 'bio_bn' => 'প্রবীন শিক্ষা সাংবাদিক', 'is_active' => true, 'order' => 1],
            ['name_bn' => 'ফাতিমা বেগম', 'name_en' => 'Fatima Begum', 'designation_bn' => 'সিনিয়র প্রতিবেদক', 'designation_en' => 'Senior Reporter', 'staff_type' => 'reporter', 'email' => 'fatima@penews.com', 'phone' => '01722222222', 'bio_bn' => 'শিক্ষা নীতি ও প্রশাসন নিয়ে কাজ করেন', 'is_active' => true, 'order' => 2],
            ['name_bn' => 'করিম উদ্দিন', 'name_en' => 'Karim Uddin', 'designation_bn' => 'প্রতিবেদক', 'designation_en' => 'Reporter', 'staff_type' => 'reporter', 'email' => 'karim@penews.com', 'phone' => '01733333333', 'bio_bn' => 'ঢাকা বিভাগের শিক্ষা সংবাদ', 'is_active' => true, 'order' => 3],
            ['name_bn' => 'নাসরিন আক্তার', 'name_en' => 'Nasrin Akhtar', 'designation_bn' => 'প্রতিবেদক', 'designation_en' => 'Reporter', 'staff_type' => 'reporter', 'email' => 'nasrin@penews.com', 'phone' => '01744444444', 'bio_bn' => 'প্রাথমিক শিক্ষা নিয়ে লেখালেখি', 'is_active' => true, 'order' => 4],
            ['name_bn' => 'ড. আবু বকর', 'name_en' => 'Dr. Abu Bakr', 'designation_bn' => 'কলামিস্ট', 'designation_en' => 'Columnist', 'staff_type' => 'columnist', 'email' => 'dr.bakr@penews.com', 'bio_bn' => 'শিক্ষা গবেষক ও কলাম লেখক', 'is_active' => true, 'order' => 5],
            ['name_bn' => 'মাসুমা খাতুন', 'name_en' => 'Masuma Khatun', 'designation_bn' => 'জেলা প্রতিবেদক', 'designation_en' => 'District Correspondent', 'staff_type' => 'correspondent', 'email' => 'masuma@penews.com', 'phone' => '01755555555', 'bio_bn' => 'রংপুর বিভাগের শিক্ষা সংবাদ', 'is_active' => true, 'order' => 6],
            ['name_bn' => 'এস এম শাহজাহান', 'name_en' => 'S M Shahjahan', 'designation_bn' => 'সম্পাদক', 'designation_en' => 'Editor', 'staff_type' => 'editor', 'email' => 'editor@penews.com', 'phone' => '01766666666', 'bio_bn' => 'দৈনিক পেন নিউজের সম্পাদক। শিক্ষা সাংবাদিকতায় দুই দশকের অভিজ্ঞতা।', 'is_active' => true, 'order' => 0],
            ['name_bn' => 'অধ্যাপক ড. মো. শফিকুল ইসলাম', 'name_en' => 'Prof. Dr. Md. Shafiqul Islam', 'designation_bn' => 'উপদেষ্টা', 'designation_en' => 'Advisor', 'staff_type' => 'advisor', 'email' => 'advisor@penews.com', 'bio_bn' => 'প্রাথমিক ও গণশিক্ষা মন্ত্রণালয়ের সাবেক সচিব। শিক্ষা খাতে বিশেষজ্ঞ।', 'is_active' => true, 'order' => 0],
        ];

        foreach ($staffs as $s) {
            Staff::firstOrCreate(['email' => $s['email']], $s);
        }

        $this->command->info('8 staff members seeded successfully.');
    }

    private function seedUsers(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@penews.com'],
            [
                'name' => 'এডমিন',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
                'is_editor' => true,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $this->command->info('Admin: admin@penews.com / admin123');

        User::updateOrCreate(
            ['email' => 'reporter@penews.com'],
            [
                'name' => 'রিপোর্টার',
                'password' => Hash::make('reporter123'),
                'is_admin' => false,
                'is_editor' => true,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $this->command->info('Reporter: reporter@penews.com / reporter123');

        User::updateOrCreate(
            ['email' => 'user@penews.com'],
            [
                'name' => 'সাধারণ ইউজার',
                'password' => Hash::make('user123'),
                'is_admin' => false,
                'is_editor' => false,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $this->command->info('User: user@penews.com / user123');
    }
}
