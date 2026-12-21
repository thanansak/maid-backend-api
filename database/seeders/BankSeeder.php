<?php

namespace Database\Seeders;

use App\Models\Bank;
use Illuminate\Database\Seeder;

class BankSeeder extends Seeder
{
    /**
     * Seed common Thai banks.
     */
    public function run(): void
    {
        $banks = [
            ['title_th' => 'ธนาคารกรุงเทพ',              'title_en' => 'Bangkok Bank',                         'sort' => 1],
            ['title_th' => 'ธนาคารกสิกรไทย',              'title_en' => 'Kasikorn Bank',                        'sort' => 2],
            ['title_th' => 'ธนาคารกรุงไทย',               'title_en' => 'Krungthai Bank',                       'sort' => 3],
            ['title_th' => 'ธนาคารไทยพาณิชย์',            'title_en' => 'Siam Commercial Bank',                 'sort' => 4],
            ['title_th' => 'ธนาคารกรุงศรีอยุธยา',         'title_en' => 'Bank of Ayudhya (Krungsri)',           'sort' => 5],
            ['title_th' => 'ธนาคารทหารไทยธนชาต',          'title_en' => 'TTB Bank',                             'sort' => 6],
            ['title_th' => 'ธนาคารออมสิน',                'title_en' => 'Government Savings Bank',              'sort' => 7],
            ['title_th' => 'ธนาคารเพื่อการเกษตรและสหกรณ์', 'title_en' => 'Bank for Agriculture and Cooperatives', 'sort' => 8],
            ['title_th' => 'ธนาคารอาคารสงเคราะห์',        'title_en' => 'Government Housing Bank',              'sort' => 9],
            ['title_th' => 'ธนาคารซีไอเอ็มบีไทย',        'title_en' => 'CIMB Thai Bank',                       'sort' => 10],
            ['title_th' => 'ธนาคารทิสโก้',                'title_en' => 'TISCO Bank',                           'sort' => 11],
            ['title_th' => 'ธนาคารแลนด์ แอนด์ เฮ้าส์',   'title_en' => 'Land and Houses Bank',                 'sort' => 12],
            ['title_th' => 'ธนาคารยูโอบี',                'title_en' => 'UOB Thailand',                         'sort' => 13],
        ];

        foreach ($banks as $bank) {
            Bank::updateOrCreate(
                ['title_en' => $bank['title_en']],
                $bank,
            );
        }
    }
}
