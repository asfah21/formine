@extends('layouts.app')

@section('title', 'SOP,IK,JSA,FROM PAM')

@section('content')

    <link type="text/css" rel="stylesheet" href="./my-css/my-sign-pad.css">

    <section class="min-h-screen bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-5xl lg:py-16 !pb-40 !pt-28">

            <img class="azvan h-auto max-w-full rounded-lg" src="{{ asset('storage/images/SOP-JSA-PAM.svg') }}"
                alt="image description">
            <div class="p-5 text-center">
                <h3 class="mt-1 mb-0 text-2xl font-extrabold tracking-tight leading-none md:text-2xl xl:text-2xl dark:text-white">
                    Search <a class="font-extrabold text-blue-500 dark:text-blue-400 hover:underline">SOP, IK, JSA, FROM</a> PAM
                </h3>
            </div>

            <div class="mx-auto">
                <!-- Input Pencarian -->
                <input type="text" id="searchInput" placeholder="Pemeliharaan Asset"
                    class="w-full px-5 py-3 mb-4 text-sm border rounded-lg focus:ring focus:ring-blue-300 dark:bg-gray-800 dark:border-gray-600 dark:text-white" />

                {{-- @php
                    $propertyDamageItems = [
                        ['name' => 'Property Damage', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1JD0LkRCHYSK57XHEn1xAWsiijVH2Em47/view?usp=drive_link'],
                    ];

                    $pengelolaanToolsDanEquipmentSupportItems = [
                        ['name' => 'Inspeksi Tool Box', 'type' => 'form', 'link' => 'https://docs.google.com/spreadsheets/d/1uuVWTZaNrKYdhezbLiynoQgdprdo4BaS/edit?usp=drive_link&ouid=105608086876609282456&rtpof=true&sd=true'],
                        ['name' => 'Inspeksi Tool Room', 'type' => 'form', 'link' => 'https://docs.google.com/spreadsheets/d/1qRtjAafjOy2gKJFIYRu14uYoqHz1X58v/edit?usp=drive_link&ouid=105608086876609282456&rtpof=true&sd=true'],
                        ['name' => 'Loogbook Peminjaman Tools', 'type' => 'form', 'link' => 'https://docs.google.com/spreadsheets/d/1hUU2OUVzGXA_AyvXeUBxv0N9y_0zR6jh/edit?usp=drive_link&ouid=105608086876609282456&rtpof=true&sd=true'],
                        ['name' => 'BA Kehilangan Tools', 'type' => 'form', 'link' => 'https://docs.google.com/document/d/1gpN_Jz-jBF0ZUin_62-0OY1MliYHCBrI/edit?usp=drive_link&ouid=105608086876609282456&rtpof=true&sd=true'],
                        ['name' => 'Pengelolaan Tools & Equipment', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1geVPr1Kdh_Jx66czSGXuvmQ53XeL4n7U/view?usp=drive_link'],
                    ];

                    $sections = [
                        ['id' => 'property-damage', 'title' => 'PROPERTY DAMAGE','type' => 'form', 'items' => $propertyDamageItems],
                        ['id' => 'tools-equipment', 'title' => 'TOOLS & EQUIPMENT','type' => 'form', 'items' => $pengelolaanToolsDanEquipmentSupportItems],
                    ];
                @endphp --}}

                @php
                    $propertyDamageItems = [
                        ['name' => 'Property Damage', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1JD0LkRCHYSK57XHEn1xAWsiijVH2Em47/view?usp=drive_link'],
                    ];

                    $otherItems = [
                        ['name' => 'Panduan Kontrol Lalu Lintas Untuk Unit Rusak', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1IfJpxcxBRsDVuVDXRNn8WwUr64lTd4ZH/view?usp=drive_link'],
                        ['name' => 'COMMISSIONING', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/19KsnzjUH6dJmYtIADUJzClgS1Qh5HO31/view?usp=drive_link'],
                        ['name' => 'Standard Job Maintenances Alat Berat', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1-9bXi8JUO3bNYFhRbhZbRlLcWdzYxGqZ/view?usp=drive_link'],
                    ];

                    $unitMaintenanceItems = [
                        ['name' => 'Pemeliharaan Preventif dan Korektif rev02', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1A8cqeBpy2AuXSLA8K81DAIYURfmE9gt8/view?usp=drive_link'],
                        ['name' => 'Periodic Service Check Tower Lamp & Ganset', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1LC2i7v7nPj3w3LMZXCHD3KWodxGBUDd9/view?usp=drive_link'],
                        ['name' => 'Backlog', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1-9J6HwQKlMyE42O0ELHAP2wc5xHj0fTu/view?usp=drive_link'],
                        ['name' => 'Periodic Service Check Ecavator', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/175q2aWBoqmhMJxU44-o6jRFjbM9GO1Pz/view?usp=drive_link'],
                        ['name' => 'Failure Analysis Report', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1Wrr_guiEyhBalmeBzgU4rI2Ealq_6yNL/view?usp=drive_link'],
                        ['name' => 'Out Site Repair Request (Permintaan Repair Bengkel Luar)', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1mNGMWbSHPRsSTRNayJf4eHTCjKiBuN_n/view?usp=drive_link'],
                        ['name' => 'Checklist Pemeriksaan Attachment Motor Grader', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1OPyjc1ApKC8AxALdiRwW1nGYWsBZ6DH_/view?usp=drive_link'],
                        ['name' => 'Daily Monitoring Activity', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/14705XJIoARIkER5gW7TaDLxS2UhJQIq1/view?usp=drive_link'],
                        ['name' => 'Claim of Warranty Report', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1GQlAX4-NNxvLdOe1yfUnxHrGYM7K2W2J/view?usp=drive_link'],
                        ['name' => 'Periodic Service Check LV', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1-VZoA8ukuS9P3F_wf9rFybhDijIO95me/view?usp=drive_link'],
                        ['name' => 'Periodic Service Check Articulated Dump Truck (ADT) rev01', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1JsKNEbE0mJOUYFjYXodVsnmwEwBCvolK/view?usp=drive_link'],
                        ['name' => 'Analisa Biaya Repair rev02', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1MMc1oVdk-ih9zU6w0WpSNTi1fTrvggx2/view?usp=drive_link'],
                        ['name' => 'Work Order delete revisi', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1NzFzOGSbfX1Q77qQ0KrH9453r-YCDoQG/view?usp=drive_link'],
                        ['name' => 'Periodic Service Check Dump Truck rev01', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/11orosSrVwVN_QYe_TD9WelQsVSfGD29M/view?usp=drive_link'],
                        ['name' => 'Periodic Service Check Motor Grader', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1g9VPbyTmwzvn9FLQfMlCKISsq-qxElgJ/view?usp=drive_link'],
                        ['name' => 'Daily Breakdown Unit rev02', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/18XSecZ47pQZt25-0QNzeW-Zez0_rcwRX/view?usp=drive_link'],
                        ['name' => 'Periodic Service Check Compactor', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1k1VNB_qJlsr0DSd8aoLjB4ThSP6o-pwV/view?usp=drive_link'],
                        ['name' => 'Canibal rev01', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1Rhb9nB4aWjf7PUxdscs47nZ-mnf2tgk3/view?usp=drive_link'],
                        ['name' => 'Periodic Service Check buldozer rev01', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1kIF-zmetIDxlXR7LkdjK7enuYIP_3IPP/view?usp=drive_link'],
                        ['name' => 'Inspeksi Backlog All Unit', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1nEUmL-bbCzmaEsgP6ksRsslxPzej6Ago/view?usp=drive_link'],
                        ['name' => 'Failure Analysis Report rev01', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1xau352oatNFHlfSD-7_1h9jrsX_8ilM5/view?usp=drive_link'],
                        ['name' => 'P2H Kompresor', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1S2QmcPamFgEyKvtCrwmJ6gKRzZ6YzCB3/view?usp=drive_link'],
                        ['name' => 'Periodic Service Check excavator', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1322rxk5rk8unZAzAGx6D8LAXdQFpnGuV/view?usp=drive_link'],
                        ['name' => 'Claim of Warranty Report', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1DmJCZrL4mm-5mNr5mMluNRs9ZHKujLCV/view?usp=drive_link'],
                        ['name' => 'Checklist Pemeriksaan Attachment Motor Grader', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1muYLoB4VUbWtaVxfZeiYzpLSAZE_XTGJ/view?usp=drive_link'],
                        ['name' => 'Checklist Pemeriksaan Attachment Dump Truck (DT)', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1ZJrwBURbhyVqszxoIcrnMlWjcUVG1ZdP/view?usp=drive_link'],
                        ['name' => 'Periodic Service Check Grader', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1c4PtaTJpRGrzlA4Tqy3eHK9Hl95O2k97/view?usp=drive_link'],
                        ['name' => 'Inspection Compactor', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1F3kPrMnbjNP_OPZp9tZr5PzOQdPtOyD6/view?usp=drive_link'],
                        ['name' => 'Inspection Excavator', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/16q54DgTKxfIiijDCNz0mrZ59SLyLUQji/view?usp=drive_link'],
                        ['name' => 'Inspection Bucket', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1QRZ1k6I0pOX_w46lR8VNPGFUSYxx4fI-/view?usp=drive_link'],
                        ['name' => 'Checklist Inspection Autolube System and Fire Suspression', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/19RRr5ckLqU6N22rRY7gEQM-XN0jcZep_/view?usp=drive_link'],
                        ['name' => 'Checklist Pemeriksaan Attachment Bulldozer', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/13l-yftoWvthhlgwTvxDSTv3zvNoiVqpc/view?usp=drive_link'],
                        ['name' => 'Program Pemeriksaan Mesin Articulated Dump Truck (ADT)', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1aVabUKw3iW-oJSRCi62nURU9eTSeivVv/view?usp=drive_link'],
                        ['name' => 'Periodic Service Check Dump Truck', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1fvhTSCfKOdr1y01-0ucTwezcer2Os2r5/view?usp=drive_link'],
                        ['name' => 'Checklist Pemeriksaan Attachment Excavator', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1PJKmBV2etQoHP-YrmlONCitzrwwehTls/view?usp=drive_link'],
                        ['name' => 'Periodic Service Check buldozer', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1Lerg7_iledGtVKEhXn9T5pM4q17pROkT/view?usp=drive_link'],
                        ['name' => 'Out Site Repair Request (Permintaan Repair Bengkel Luar)', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1vs9u4NTs5nCxDlT9tjPjQN9PTltE_cd7/view?usp=drive_link'],
                        ['name' => 'Inspection Track Dozer', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/11Rs_mNBRuabgL7DXm_nUl9A7sj1lCtqL/view?usp=drive_link'],
                        ['name' => 'Daftar Inventaris dan Jadwal Perawatan Peralatan Operasional', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1V1AlolkUt4jUsNacOuVmvKMI01GzL90d/view?usp=drive_link'],
                        ['name' => 'Pemeliharaan Preventif dan Korektif', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1h3hNfo2BmSO7A3dzdIOGsC4GU00KezMV/view?usp=drive_link'],
                        ['name' => 'Job Card', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1mF0xZxWa6RTZx7OPAhXbQmyDxRj8L_Mc/view?usp=drive_link'],
                        ['name' => 'Backlog', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1aQXar3ivqPWCYcwhM97F84Ov-3L_xhQq/view?usp=drive_link'],
                        ['name' => 'Checklist Inspeksi Forklift', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1-ItOIj_JjllW0GBbxLaKHnnXJuzsx1gp/view?usp=drive_link'],
                        ['name' => 'Spare Part', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1qiY7xk0ut5fnAA8Ve-yzcKlzEDljao0D/view?usp=drive_link'],
                        ['name' => 'Work Order', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1IXvjmRL8bDSG-qTTOU-8Zjlc18VEOgQC/view?usp=drive_link'],
                        ['name' => 'Daily Monitoring Activity', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1zDVxuWo3-JomJ5Iv_2GMOkyGm2xM9Hr4/view?usp=drive_link'],
                        ['name' => 'Canibal', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1_c-mU2_bpt1sXEM2t_REpYdv89F2RRt9/view?usp=drive_link'],
                        ['name' => 'Checklist Inspeksi Motor Grader', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1Elwt_cKIUHARgHei2Q3a3WQDQFokz2yb/view?usp=drive_link'],
                        ['name' => 'Daily Breakdown Unit rev01', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1a3px3tAG0il8Ek-b5wiN5fy0Z2VWmMq1/view?usp=drive_link'],
                        ['name' => 'Analisa Biaya Repair Unit Accident', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/17MD-HT6X8RNIzrg6rBmgofdIJo4Uxmdo/view?usp=drive_link'],
                        ['name' => 'Periodic Service Check Articulated Dump Truck (ADT)', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1gqLqDqbOeI0gqlDsasgAKYs0IcTn6QDD/view?usp=drive_link'],
                        ['name' => 'Failure Analysis Report rev01', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1g8oZbhNjb1PyflIjDHE545xLfdRJXHrG/view?usp=drive_link'],
                        ['name' => 'Lubricant', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1KPbq30xrD97Y6K-VxJ5g6vVuHOk0YRTt/view?usp=drive_link'],
                        ['name' => 'Replacement Tyre', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1plTDtiZfg8gKUHxjzClZG-8Nruy1h8B5/view?usp=drive_link'],
                    ];

                    $calibrationItems = [
                        ['name' => 'Daftar Alat Ukur', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1CPGqTTAPEgsGqWzm8E7V9-7-HAP2BO2g/view?usp=drive_link'],
                        ['name' => 'Jadwal Kalibrasi Tahunan', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1N9_Z15Li9K4_1Pd8aJCzT1SlvWGppCkV/view?usp=drive_link'],
                        ['name' => 'Kalibrasi', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1zKmJbxX8cArf5Kaba14C8km_BDPP6Bg7/view?usp=drive_link'],
                        ['name' => 'Jadwal Kalibrasi Tahunan', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1dTnfTzCv69D26f3WAoyc655T3c_CVf9i/view?usp=drive_link'],
                        ['name' => 'Daftar Alat Ukur', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1S9ZIeMleCwE3Rrflm1U7Xmtx6J4gaFe3/view?usp=drive_link'],
                        ['name' => 'Kalibrasi', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1yEUzJIu8fBlwP4vSrOdze2jy8NZ8CSRW/view?usp=drive_link'],
                    ];

                    $assetMaintenanceItems = [
                        ['name' => 'Pemeliharaan Aset rev02', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1T845GAsxUBH3rTtygskK7Z1VgQRVXqM7/view?usp=drive_link'],
                        ['name' => 'Jadwal Perawatan Peralatan rev02', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1h_XIXwDNDGu8J7xndzdJ7afRjyTnn-Ae/view?usp=drive_link'],
                        ['name' => 'Usulan Penghapusan Aset', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1BdNwYdf-FcT0O1Xl035K7xeflLquI_Er/view?usp=drive_link'],
                        ['name' => 'Pemeliharaan Aset rev01', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/17O72B-0hsFgGoCTj0vUGNuMZPbU6Ctwd/view?usp=drive_link'],
                        ['name' => 'Berita Acara Pemeriksaan Aset', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1T903tvXE5gpUboiMs2pZ2DYnbMB_JJI1/view?usp=drive_link'],
                        ['name' => 'Jadwal Perawatan Peralatan', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1SPM6x_HU6NncaqAijn3jD0kFNOBU3-Bs/view?usp=drive_link'],
                    ];

                    $pengelolaanToolsDanEquipmentSupportItems = [
                        ['name' => 'Logbook Peminjaman Tools', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1hUU2OUVzGXA_AyvXeUBxv0N9y_0zR6jh/view?usp=drive_link'],
                        ['name' => 'Pengelolaan Tools Facility Equipment Support', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1geVPr1Kdh_Jx66czSGXuvmQ53XeL4n7U/view?usp=drive_link'],
                        ['name' => 'Inspeksi Tool Room', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1qRtjAafjOy2gKJFIYRu14uYoqHz1X58v/view?usp=drive_link'],
                        ['name' => 'Laporan Hasil Kalibrasi Tool', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1QLwzlvTmajhWR1F1DhgW-scxnHQLFS7c/view?usp=drive_link'],
                        ['name' => 'Pengajuan Permintaan Tools', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1IORW4pKw3riNk8wSuXr-uV3dZQR-tfxr/view?usp=drive_link'],
                        ['name' => 'Inspeksi Tool Box', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1uuVWTZaNrKYdhezbLiynoQgdprdo4BaS/view?usp=drive_link'],
                        ['name' => 'Laporan Hasil Kalibrasi Tool', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1jJ0nvp3ke49W414WbtVLgvBAqKVcsgK7/view?usp=drive_link'],
                        ['name' => 'Logbook Peminjaman Tools', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1qQY9AdL4JsM7sIMG0hmIMwGVdDFZH1WH/view?usp=drive_link'],
                        ['name' => 'Inspeksi Tool Room', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1nBxLM36z-PBLBcP0dFBq0kKiNiRQB5cY/view?usp=drive_link'],
                        ['name' => 'Inspeksi Tool Box', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1QtnGhUTL8iQ5AAAleYpdoR_0nTzdYd5n/view?usp=drive_link'],
                        ['name' => 'Pengelolaan Tools Facility Equipment Support', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1iulynQbu_t7EkMSmGV0kfEGgWsq7g2EN/view?usp=drive_link'],
                        ['name' => 'Pengajuan Permintaan Tools', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1ieHvHr7ExROxS0EcXeq5P6Atl3nocMsu/view?usp=drive_link'],
                    ];

                    $tyreManagementItems = [
                        ['name' => 'PARAMETER TYRE_Controlled Copy', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1cgqI0w2XPprloZ97LpO-xk2A0e5VCxFB/view?usp=drive_link'],
                        ['name' => 'Tyre Management', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1CIyEhAXOR_N-HkNNAZZqilpG9_qCpJgx/view?usp=drive_link'],
                        ['name' => 'Melepas dan Memasang Ban dari Rim', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1kbOBqQHQA2293GQFMkr9Pqof_9A1tlwW/view?usp=drive_link'],
                        ['name' => 'Pemasangan, Pelepasan dan Pemeriksaan Ban Rim Split', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1_0s9ZiWdr8XrHPM6KoFbwrujo3OF0GYN/view?usp=drive_link'],
                        ['name' => 'Pekerjaan Tyre Repair rev01', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1kHnHyNHBo-1lqOGskM1HzCL7rKJkV_Mr/view?usp=drive_link'],
                        ['name' => 'Melepas dan Memasang Tyre Motor Greader rev01', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1tDFte1D1UXSXXnCwa1D9R3e977s8kTgZ/view?usp=drive_link'],
                        ['name' => 'Melepas dan Memasang Tyre Dump Truck, Crane Truck, Fuel Truck, Manhaul, LV', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1ysuFIUsnWIzIria36jdnHZcxkC8u8c60/view?usp=drive_link'],
                        ['name' => 'Melepas dan Memasang Tyre ADT rev01', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/19hUkCwJaHkROWiwiKOzwPk94jQPKrYn2/view?usp=drive_link'],
                        ['name' => 'Pengecekan Fisik Tyre, Air Pressure Tyre, Rim', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1kxlcPVx6jrJk6jPdHOh0AYiPmesvOtnH/view?usp=drive_link'],
                        ['name' => 'Melepas dan Memasang Tyre Compactor', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1nQGt4Ly3ObJwnXv5ny5HGDc9aWHdp-tc/view?usp=drive_link'],
                        ['name' => 'Melepas dan Memasang Ban DT,FT,HM,LV  dari Rim', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1iVPkRimzInvMFC-Ukl_vcBi64xdmBWRO/view?usp=drive_link'],
                        ['name' => 'Kartu Identitas Ban', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1DGQGI-eyRJzf4G3midHEByx6GmQO3CFY/view?usp=drive_link'],
                        ['name' => 'Penyimpanan Tyre, RimVelg dan Komponennya', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1_2Jw20t4e7MUAkq0eSnNsVlRkqEztRtZ/view?usp=drive_link'],
                        ['name' => 'Penggunaan Dongkrak Manual (Jack Botlle) rev01', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1VAQ-kJZ0VxtY0Vo4HG1zoug7fKARt617/view?usp=drive_link'],
                        ['name' => 'Kartu Identitas Ban', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1HYShraTtsqieW4wC0aA5Jyyne_v8ogKC/view?usp=drive_link'],
                        ['name' => 'Tyre Repair', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1L9KK2Tvohw7leHxH0kYuWVMfX4ojtHrS/view?usp=drive_link'],
                        ['name' => 'Pemasangan, Pelepasan dan Pemeriksaan Ban Rim Split', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/16H9r28GOBNDyx8JqnjCFDVxHcabIGmPC/view?usp=drive_link'],
                        ['name' => 'Inspeksi Tekanan dan Kondisi Tyre', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1g1VDBum1OZAFQusIOXqVXJfAFAro1oUd/view?usp=drive_link'],
                        ['name' => 'Pemasangan dan Pelepasan Ban ADT', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1cdGOpAB7LbALAmzClLJSMTNr8wAPpWw6/view?usp=drive_link'],
                        ['name' => 'Tyre Analysis & Recommendation', 'type' => 'form', 'link' => 'https://drive.google.com/file/d/1nt8epANU0nkRh7B_UD9N4XqL7L2ZsUDE/view?usp=drive_link'],
                        ['name' => 'Penggunaan Dongkrak', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1xE-mvAZF-q1ykuh2TRBD7ytwutgfkp4i/view?usp=drive_link'],
                        ['name' => 'Pemasangan dan Pelepasan Ban Grader', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1ZsYXefhfxZg3u9i-9oxKpLtoAtoxBWtx/view?usp=drive_link'],
                        ['name' => 'Tyre Management', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1DkJBj5Z0W2-uVloJXaBtDKY0DvNfIh7u/view?usp=drive_link'],
                        ['name' => 'Melepas dan Memasang Ban dari Rim', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1nc5Jkwv02r9rYlSM62d8IDL7OlgC6Gln/view?usp=drive_link'],
                    ];

                    $generalWorkItems = [
                        ['name' => 'Melepas dan Memasang Tyre', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/152Jo38ZyOhAMjJW4B_8JAfwSRd8TZ00k/view?usp=drive_link'],
                        ['name' => 'Backlog', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1L9qEQySegaI5W994PknDGasYV66xGDd-/view?usp=drive_link'],
                        ['name' => 'Pengoperasian Kompresor Udara', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1YZdO-2g4Ccc-9TtozLcSCLQBY59ChxaS/view?usp=drive_link'],
                        ['name' => 'Pengoperasian Mesin Bor Tangan', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/199RfaLrqvzBV-NbKqYH_AOH9UwPwNJ7Z/view?usp=drive_link'],
                        ['name' => 'Greasing', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1EOk8ZbH_Z9oPJjoBWdSBgZounaa3Cl5a/view?usp=drive_link'],
                        ['name' => 'Remove & Install System Hydraulic', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1eNu_MAKIgtLgxc_CgG59cbyTaaZMaWw2/view?usp=drive_link'],
                        ['name' => 'Pengelasan', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1NPLcf8Ts7l1b4xz86W_TILiNCzlRoCX8/view?usp=drive_link'],
                        ['name' => 'Pengerjaan Undercarriage', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1Lp_QY7ZTBA4vQWlROHZehgjmxONX1dAc/view?usp=drive_link'],
                        ['name' => 'Memasang Cylinder Unit Excavator', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1so7VnzIoANir5pzVHlOGfNmvrzXHbGjg/view?usp=drive_link'],
                        ['name' => 'Pengoperasian Las & Cutting Oxygen Acytilene -Controlled Copy', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1yUeMocE5CSmiFF-5Mc8A54VU0XuMgk04/view?usp=drive_link'],
                        ['name' => 'Pengoperasian Mesin Gerinda Tangan', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1Ea0nfeIt86_FGdw3rlBVN8wSlskCzUqW/view?usp=drive_link'],
                        ['name' => 'Pemeriksaan & Penyetelan Rem Tangan Unit Dump Truck', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1W5BMTILcgczVlbzzCrnuTjzO0s1OF-lJ/view?usp=drive_link'],
                        ['name' => 'Pengerjaan Undercarriage', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/10CWACNn_1ACi8JosuZcVqVnLOvQ409ps/view?usp=drive_link'],
                        ['name' => 'Melepas dan Memasang Tyre', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1s9eTNEIJrOEa8DdBFqt84itihfMvrEYH/view?usp=drive_link'],
                        ['name' => 'Greasing', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/10oGSW_2XvtybsdppTzn_jtCPm3b8WrnS/view?usp=drive_link'],
                        ['name' => 'Pengoperasian Las & Cutting Oxygen Acytilene -Controlled Copy', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/181EAitmFKovPc3URl9BVr7hFEuVmcSD3/view?usp=drive_link'],
                        ['name' => 'Pengelasan', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1cIH7AgRoCRxM56-houaP57EFv3IErSRl/view?usp=drive_link'],
                        ['name' => 'Memasang Cylinder Unit Excavator', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1UEeRLHyaR6cwDVUQjBpKuI1UKUmzJHIu/view?usp=drive_link'],
                        ['name' => 'Remove & Install System Hydraulic', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1Gse_6RyNgti2h2B8G3MMyjACD39uAf1Q/view?usp=drive_link'],
                        ['name' => 'Pemeriksaan & Penyetelan Rem Tangan Unit Dump Truck', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1ENqKKGs7k6MVI4I4rVBwe5FvfoRwmZjv/view?usp=drive_link'],
                        ['name' => 'Pengoperasian Kompresor Udara', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1OpNOUEhQ5x9qPh28CiOq3JszhKLefP2n/view?usp=drive_link'],
                        ['name' => 'Pengoperasian Mesin Bor Tangan', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1Ih7IzqbkX9YBzUvxWDm-BTsX09-A-2HJ/view?usp=drive_link'],
                        ['name' => 'Backlog', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/13oDjyBr8ROah9crfXw2BYZ4GQnJ_hLcn/view?usp=drive_link'],
                        ['name' => 'Pengoperasian Mesin Gerinda Tangan', 'type' => 'sop', 'link' => 'https://drive.google.com/file/d/1R7LSRX9S-wFbQ6aiE6135-pWxpsg3eYW/view?usp=drive_link'],
                    ];

                    $sections = [
                        ['id' => 'property-damage', 'title' => 'PROPERTY DAMAGE', 'type' => 'form', 'items' => $propertyDamageItems],
                        ['id' => 'other-documents', 'title' => 'OTHER DOCUMENTS', 'type' => 'form', 'items' => $otherItems],
                        ['id' => 'unit-maintenance', 'title' => 'UNIT MAINTENANCE', 'type' => 'form', 'items' => $unitMaintenanceItems],
                        ['id' => 'calibration', 'title' => 'CALIBRATION', 'type' => 'form', 'items' => $calibrationItems],
                        ['id' => 'asset-maintenance', 'title' => 'ASSET MAINTENANCE', 'type' => 'form', 'items' => $assetMaintenanceItems],
                        ['id' => 'tools-equipment', 'title' => 'TOOLS & EQUIPMENT', 'type' => 'form', 'items' => $pengelolaanToolsDanEquipmentSupportItems],
                        ['id' => 'tyre-management', 'title' => 'TYRE MANAGEMENT', 'type' => 'form', 'items' => $tyreManagementItems],
                        ['id' => 'general-work', 'title' => 'GENERAL WORK', 'type' => 'form', 'items' => $generalWorkItems],
                    ];
                @endphp


                @foreach ($sections as $section)
                    <x-dropdown-section
                        :id="$section['id']"
                        :title="$section['title']"
                        :type="$section['type']"
                        :badge="$section['badge'] ?? null"
                        :items="$section['items']"
                    />
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white dark:bg-gray-900">
        <div class="py-10 px-10 mb-10 sm:py-10 bg-gray-50 lg:py-20 dark:bg-gray-800 border-t border-b border-gray-100 dark:border-gray-700">
            <div class="mx-auto max-w-screen-md sm:text-center">
                <h2 class="mb-4 text-3xl tracking-tight font-extrabold text-gray-900 sm:text-4xl dark:text-white">Saran dan Masukan</h2>
                <p class="mx-auto mb-8 max-w-2xl font-light text-gray-500 md:mb-12 sm:text-xl dark:text-gray-400">
                    Kami ingin tahu pendapatmu! Bagikan saran atau masukan supaya kami bisa jadi lebih baik. Silakan isi form berikut ini.
                </p>

                <form action="{{ route('feedback.submit') }}" method="POST">
                    @csrf
                    <div class="items-center mx-auto mb-3 space-y-4 max-w-screen-sm sm:flex sm:space-y-0">
                        <div class="relative w-full">
                            <label for="email"
                                class="hidden mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Email
                                address</label>
                            <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor"
                                    class="w-5 h-5 text-gray-500 dark:text-gray-400">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                                </svg>
                            </div>
                            <input class="hidden" type="email" id="email" name="email"
                                value="asfah21@gmail.com">
                            <input
                                class="block p-3 pl-10 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 sm:rounded-none sm:rounded-l-lg focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                placeholder="Ketik saran..." type="text" name="feedback" id="email"
                                required="">
                        </div>
                        <div>
                            <button type="submit"
                                class="py-3 px-5 w-full text-sm font-medium text-center text-white rounded-lg border cursor-pointer bg-primary-700 border-primary-600 sm:rounded-none sm:rounded-r-lg hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">Kirim</button>
                        </div>
                    </div>
                    <div
                        class="mx-auto max-w-screen-sm text-xs text-left text-gray-500 newsletter-form-footer dark:text-gray-300 italic">
                        Your thoughts matter to us, we’d love to hear 'em.</div>
                </form>
            </div>
        </div>
    </section>

    <script>
        // ==== Dropdown sections (accordion: membuka satu otomatis menutup yang lain) ====
        document.querySelectorAll('.dropdown-toggle').forEach(function(toggle) {
            toggle.addEventListener('click', function() {
                const panel = document.getElementById(toggle.dataset.panel);
                const wasHidden = panel.classList.contains('hidden');

                // Jika membuka dropdown, tutup semua dropdown lain terlebih dahulu
                if (wasHidden) {
                    document.querySelectorAll('.dropdown-panel').forEach(function(otherPanel) {
                        if (otherPanel !== panel && !otherPanel.classList.contains('hidden')) {
                            otherPanel.classList.add('hidden');
                            const otherToggle = document.querySelector('.dropdown-toggle[data-panel="' + otherPanel.id + '"]');
                            if (otherToggle) {
                                otherToggle.setAttribute('aria-expanded', 'false');
                                otherToggle.querySelector('.dropdown-chevron').classList.remove('rotate-180');
                            }
                        }
                    });
                }

                const isHidden = panel.classList.toggle('hidden');
                toggle.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
                toggle.querySelector('.dropdown-chevron').classList.toggle('rotate-180');
            });
        });

        // ==== Pencarian (mencakup semua dropdown) ====
        document.getElementById('searchInput').addEventListener('input', function() {
            const filter = this.value.toLowerCase();
            const items = document.querySelectorAll('.dropdown-panel a');
            const toggles = document.querySelectorAll('.dropdown-toggle');

            toggles.forEach(function(toggle) { // Sembunyikan semua header dropdown saat mengetik
                toggle.style.display = 'none';
            });

            items.forEach(function(item) {
                const text = item.textContent.toLowerCase();
                item.style.display = text.includes(filter) ? 'flex' : 'none';
            });

            if (filter === '') {
                toggles.forEach(function(toggle) {
                    toggle.style.display = 'flex';
                });
            }

            // Buka otomatis dropdown yang berisi item yang cocok dengan pencarian
            document.querySelectorAll('.dropdown-panel').forEach(function(panel) {
                const hasMatch = Array.from(panel.querySelectorAll('a'))
                    .some(function(a) { return a.style.display === 'flex'; });

                if (hasMatch && filter !== '') {
                    panel.classList.remove('hidden');
                    const toggle = document.querySelector('.dropdown-toggle[data-panel="' + panel.id + '"]');
                    if (toggle) {
                        toggle.setAttribute('aria-expanded', 'true');
                        toggle.querySelector('.dropdown-chevron').classList.add('rotate-180');
                    }
                }
            });
        });
    </script>

@endsection
