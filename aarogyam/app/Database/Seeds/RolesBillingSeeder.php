<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RolesBillingSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // Staff users (editor + receptionist) — idempotent by email
        $staff = [
            ['Editor User','editor@aarogyamnaturopathy.in','editor','editor@123','+91-9000000010'],
            ['Reception Desk','reception@aarogyamnaturopathy.in','receptionist','recept@123','+91-9000000020'],
        ];
        foreach ($staff as $s) {
            $existing = $this->db->table('users')->where('email',$s[1])->get()->getRowArray();
            if ($existing) continue;
            $this->db->table('users')->insert([
                'name'=>$s[0],'email'=>$s[1],'role'=>$s[2],
                'password'=>password_hash($s[3], PASSWORD_DEFAULT),
                'phone'=>$s[4],'created_at'=>$now,'updated_at'=>$now,
            ]);
        }

        // Payment gateway + invoice settings — idempotent
        $newSettings = [
            // Payments
            ['payment.default_gateway','razorpay','text','Default Payment Gateway (razorpay | phonepe)','payment'],
            ['payment.razorpay.enabled','1','text','Enable Razorpay (1/0)','payment'],
            ['payment.phonepe.enabled','0','text','Enable PhonePe (1/0)','payment'],
            ['payment.phonepe.merchant_id','','text','PhonePe Merchant ID','payment'],
            ['payment.phonepe.salt_key','','text','PhonePe Salt Key','payment'],
            ['payment.phonepe.salt_index','1','text','PhonePe Salt Index','payment'],
            ['payment.phonepe.env','UAT','text','PhonePe Env (UAT for test, PROD for live)','payment'],

            // Invoicing / Billing
            ['invoice.enabled','1','text','Auto-generate bill/invoice on booking (1/0)','invoice'],
            ['invoice.prefix','AAR-','text','Invoice Number Prefix','invoice'],
            ['invoice.next_number','1001','text','Next Invoice Number','invoice'],
            ['invoice.company_name','Kesav Aarogyam Naturopathy & Panchkarma Center','text','Company Name (on bill)','invoice'],
            ['invoice.company_address','Kesav Aarogyam, Haridwar, Uttarakhand, India · PIN 249401','textarea','Company Address (on bill)','invoice'],
            ['invoice.company_phone','+91-9876543210','text','Company Phone (on bill)','invoice'],
            ['invoice.company_email','info@aarogyamnaturopathy.in','text','Company Email (on bill)','invoice'],
            ['invoice.company_gstin','','text','Company GSTIN (optional)','invoice'],
            ['invoice.tax_percent','0','text','Default Tax / GST %','invoice'],
            ['invoice.terms','1. Payment is due at time of booking (online only).\n2. Cancellations 24 hours prior are eligible for full refund.\n3. No-show bookings are non-refundable.\n4. This is a computer-generated invoice; no signature required.','textarea','Invoice Terms','invoice'],
        ];
        foreach ($newSettings as $s) {
            $existing = $this->db->table('settings')->where('key',$s[0])->get()->getRowArray();
            if ($existing) continue;
            $this->db->table('settings')->insert([
                'key'=>$s[0],'value'=>$s[1],'type'=>$s[2],'label'=>$s[3],'section'=>$s[4],
                'created_at'=>$now,'updated_at'=>$now,
            ]);
        }
    }
}
