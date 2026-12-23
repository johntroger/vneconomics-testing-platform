<?php
declare(strict_types=1);

/**
 * Idempotent Seeder for the Open Free Course:
 * "Kinh tế Vĩ mô (000841)" — Khoa Quản trị Kinh doanh, Ngành Kinh tế số (ĐH Nguyễn Tất Thành)
 * Built faithfully from the official 24-page syllabus (7 Chapters, 5 CLOs, 20-20-60 weights, 6-criteria Rubric).
 */

function ensureMacroEconomicsFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'pub_macro_000841';
    $now = gmdate('Y-m-d\TH:i:s\Z');
    $syllabus = [
        'instructorName' => 'Ban biên tập VNEconomics',
        'instructorTitle' => 'Hệ thống Học tập Mở VNEconomics',
        'officeHours' => '45 giờ lý thuyết + 105 giờ tự học (Tổng 150 giờ • 3 Tín chỉ)',
        'contactEmail' => 'info.vneconomics@gmail.com',
        'learningOutcomes' => [
            'CLO1 (K1): Hiểu biết về các khái niệm kinh tế vĩ mô, cách tính sản lượng quốc gia, xác định sản lượng cân bằng, chính sách tài khóa – ngoại thương, tiền tệ ngân hàng, mô hình IS-LM, lạm phát và thất nghiệp.',
            'CLO2 (K2): Phân tích được đặc điểm vĩ mô trong nền kinh tế số.',
            'CLO3 (K3): Nhận định được mục tiêu, tầm quan trọng của chính sách tài khóa và tiền tệ, các vấn đề về chu kỳ kinh doanh nhằm sử dụng hiệu quả nguồn lực của doanh nghiệp.',
            'CLO4 (S1): Trình bày được bản chất của hiện tượng kinh tế, tính quy luật và xu hướng vận động của các hiện tượng kinh tế thị trường.',
            'CLO5 (A1): Tuân thủ pháp luật, khách quan và sự thật, trách nhiệm xã hội và đạo đức nghề nghiệp.',
        ],
        'gradingWeights' => [
            'quizPercent' => 60,
            'assignmentPercent' => 20,
            'completionPercent' => 20,
        ],
        'certificateEnabled' => true,
        'certificateMinCompletion' => 80,
        'certificateMinScore10' => 4.0,
        'weeklySchedule' => [
            ['week' => 'Tuần 1 (15g)', 'topic' => 'Chương 1: Khung phân tích Kinh tế Vĩ mô', 'activity' => 'Bài giảng + Flashcards + Quiz C1'],
            ['week' => 'Tuần 2 (15g)', 'topic' => 'Chương 2: Đo lường Sản lượng Quốc gia', 'activity' => 'Công thức GDP/GNP + Flashcards + Quiz C2'],
            ['week' => 'Tuần 3 (15g)', 'topic' => 'Chương 3: Tổng chi tiêu và Mô hình Số nhân', 'activity' => 'Mô hình số nhân + Quiz C3 + Bài tập 1 (20%)'],
            ['week' => 'Tuần 4 (15g)', 'topic' => 'Chương 4: Thị trường Tiền tệ và Chính sách Tiền tệ', 'activity' => 'NHTW & IS-LM + Flashcards + Quiz C4'],
            ['week' => 'Tuần 5 (15g)', 'topic' => 'Chương 5: Thị trường Ngoại hối & Cán cân Thanh toán', 'activity' => 'Tỷ giá & BOP + Quiz C5'],
            ['week' => 'Tuần 6 (35g)', 'topic' => 'Chương 6: Tổng cung, Tổng cầu và Cân bằng Vĩ mô', 'activity' => 'Mô hình AS-AD + Bài tập Giữa kỳ (20%) + Quiz C6'],
            ['week' => 'Tuần 7 (40g)', 'topic' => 'Chương 7: Thất nghiệp và Lạm phát', 'activity' => 'Phillips & Fisher + Flashcards + Ôn thi Cuối kỳ (60%)'],
        ],
        'capstoneScenario' => [
            'title' => 'Hồ sơ theo dõi 1 nền kinh tế thực tế: Việt Nam 2024–2026',
            'description' => 'Xuyên suốt 7 chương, bạn đóng vai chuyên viên phân tích vĩ mô theo dõi sát số liệu GDP, lạm phát, lãi suất, tỷ giá và việc làm của Việt Nam trong kỷ nguyên kinh tế số.',
            'deliverables' => [
                'Báo cáo phân rã GDP & Số nhân tài khóa (C2–C3)',
                'Phân tích cú sốc AS–AD & Phối hợp chính sách (C4–C6)',
                'Đề tổng hợp Cuối kỳ 7 chương (≥ 60%)',
            ],
        ],
        'resourcePortals' => [
            ['name' => 'Tổng cục Thống kê (GSO)', 'url' => 'https://www.gso.gov.vn/', 'category' => 'Số liệu VN'],
            ['name' => 'Ngân hàng Nhà nước (SBV)', 'url' => 'https://www.sbv.gov.vn/', 'category' => 'Tiền tệ'],
            ['name' => 'World Bank Open Data', 'url' => 'https://data.worldbank.org/country/vietnam', 'category' => 'Quốc tế'],
            ['name' => 'IMF DataMapper', 'url' => 'https://www.imf.org/external/datamapper/', 'category' => 'Quốc tế'],
            ['name' => 'FRED Economic Data', 'url' => 'https://fred.stlouisfed.org/', 'category' => 'Biểu đồ'],
        ],
    ];

    $rubricStruct = [
        ['criterion' => 'Format & trình bày', 'weightPercent' => 10, 'maxPoints' => 1.0, 'description' => 'Bố cục logic, font chữ nhất quán, bảng biểu rõ ràng, không lỗi chính tả.'],
        ['criterion' => 'Hiểu & đáp ứng yêu cầu', 'weightPercent' => 15, 'maxPoints' => 1.5, 'description' => 'Trả lời toàn diện, đúng trọng tâm từng ý hỏi trong đề bài.'],
        ['criterion' => 'Áp dụng kiến thức đã học', 'weightPercent' => 20, 'maxPoints' => 2.0, 'description' => 'Vận dụng chính xác công thức, mô hình và lý thuyết kinh tế vĩ mô.'],
        ['criterion' => 'Phân tích, lập luận & tư duy', 'weightPercent' => 20, 'maxPoints' => 2.0, 'description' => 'Lập luận nhân quả chặt chẽ, có nhận định và đánh giá cá nhân sâu sắc.'],
        ['criterion' => 'Minh chứng & ví dụ thực tế', 'weightPercent' => 15, 'maxPoints' => 1.5, 'description' => 'Dẫn nguồn số liệu thực tế Việt Nam (GSO/SBV/WB) hoặc bối cảnh kinh tế số thuyết phục.'],
        ['criterion' => 'Tính sáng tạo & trung thực học thuật', 'weightPercent' => 20, 'maxPoints' => 2.0, 'description' => 'Trình bày sáng tạo, có trích dẫn nguồn, không sao chép nguyên văn từ AI/nguồn khác.'],
    ];

    $topic0Items = [
        [
            'id' => 'pub_i00_guide', 'mod' => 'pub_m00', 'type' => 'ARTICLE', 'min' => 5, 'sort' => 0, 'externalUrl' => '',
            'title' => 'Hướng dẫn lộ trình học 7 tuần & Quy chế đánh giá 20–20–60',
            'summary' => 'Cách học hiệu quả 150 giờ (45g lý thuyết + 105g tự học) và điều kiện nhận Chứng nhận hoàn thành.',
            'content' => "1. Cấu trúc học phần Kinh tế Vĩ mô (Mã HP: 000841 — 3 Tín chỉ):\n• 7 Chương xuyên suốt từ đo lường GDP, mô hình số nhân Keynes, thị trường tiền tệ – ngoại hối, mô hình tổng cung – tổng cầu ($AS - AD$) đến lạm phát & thất nghiệp.\n\n2. Vòng lặp học hiệu quả ở mỗi chương (chuẩn VNEconomics LMS):\n• Bước 1: Đọc Bài giảng tóm tắt & nắm chắc công thức KaTeX.\n• Bước 2: Lật Flashcards ghi nhớ chủ động trước khi làm bài.\n• Bước 3: Làm Quiz cuối chương (chấm ngay, câu sai tự lưu vào Sổ câu sai).\n• Bước 4: Nộp 2 Bài tập vận dụng thực tế Việt Nam theo bảng Rubric 6 tiêu chí.\n\n3. Trọng số điểm & Chứng nhận:\n• Quá trình (Hoàn thành học liệu): 20% | Bài tập vận dụng: 20% | Quiz & Ôn thi cuối kỳ: 60%.\n• Đạt ≥ 80% tiến độ và điểm tổng kết ≥ 4.0/10 để mở khóa Chứng nhận hoàn thành (PDF + QR xác thực).",
            'config' => [],
        ],
        [
            'id' => 'pub_i00_portals', 'mod' => 'pub_m00', 'type' => 'DOCUMENT', 'min' => 5, 'sort' => 1, 'externalUrl' => 'https://www.gso.gov.vn/',
            'title' => 'Cổng số liệu Kinh tế Vĩ mô Việt Nam chính thức (Tổng cục Thống kê — GSO)',
            'summary' => 'Tra cứu số liệu GDP, CPI, lạm phát, xuất nhập khẩu và thất nghiệp thực tế để làm Bài tập 1 & Giữa kỳ.',
            'content' => 'Sử dụng cổng số liệu chính thức của Tổng cục Thống kê Việt Nam (GSO) cùng các cổng SBV, World Bank, IMF ở phần Tổng quan để trích dẫn số liệu thực tế cho Dự án theo dõi nền kinh tế Việt Nam 2024–2026.',
            'config' => [],
        ],
    ];

    try {
        $chk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $chk->execute([$classId]);
        if ($chk->fetchColumn()) {
            // Idempotent upgrade to Course Standard v1.0 if Topic 0 (pub_m00) does not exist yet
            $m0Chk = $pdo->prepare('SELECT 1 FROM lms_modules WHERE id = ? LIMIT 1');
            $m0Chk->execute(['pub_m00']);
            if (!$m0Chk->fetchColumn()) {
                $pdo->prepare('UPDATE lms_classes SET syllabus_json = ?, updated_at = ? WHERE id = ?')
                    ->execute([json_encode($syllabus, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $now, $classId]);
                $pdo->prepare('UPDATE lms_modules SET sort_order = sort_order + 1 WHERE class_id = ?')
                    ->execute([$classId]);
                $pdo->prepare(
                    'INSERT INTO lms_modules (id, class_id, title, description, sort_order, is_published, created_at, updated_at)
                     VALUES (?, ?, ?, ?, 0, 1, ?, ?)'
                )->execute([
                    'pub_m00',
                    $classId,
                    'Tổng quan & Định hướng học tập (000841)',
                    'Giới thiệu học phần, lộ trình 7 tuần (150 giờ), kho dữ liệu vĩ mô chuẩn và quy chế chấm điểm 20–20–60.',
                    $now,
                    $now,
                ]);
                $iUp = $pdo->prepare(
                    'INSERT INTO lms_items (id, class_id, module_id, item_type, title, summary, content_text, file_url, file_name, file_size, file_mime, external_url, config_json, estimated_minutes, sort_order, is_published, created_at, updated_at)
                     VALUES (?, ?, ?, ?, ?, ?, ?, \'\', \'\', 0, \'\', ?, ?, ?, ?, 1, ?, ?)'
                );
                foreach ($topic0Items as $t0) {
                    $iUp->execute([
                        $t0['id'],
                        $classId,
                        $t0['mod'],
                        $t0['type'],
                        $t0['title'],
                        $t0['summary'],
                        $t0['content'],
                        (string) ($t0['externalUrl'] ?? ''),
                        json_encode($t0['config'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                        $t0['min'],
                        $t0['sort'],
                        $now,
                        $now,
                    ]);
                }
                foreach (['pub_i03_assign', 'pub_i06_assign'] as $aid) {
                    $aStmt = $pdo->prepare('SELECT config_json FROM lms_items WHERE id = ? LIMIT 1');
                    $aStmt->execute([$aid]);
                    $rawCfg = (string) ($aStmt->fetchColumn() ?: '{}');
                    $cfgArr = json_decode($rawCfg, true);
                    if (!is_array($cfgArr)) {
                        $cfgArr = ['maxPoints' => 10];
                    }
                    $cfgArr['rubric'] = $rubricStruct;
                    $pdo->prepare('UPDATE lms_items SET config_json = ?, updated_at = ? WHERE id = ?')
                        ->execute([json_encode($cfgArr, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $now, $aid]);
                }
            } else {
                // Keep instructor contact metadata synced for existing open course rows
                $sChk = $pdo->prepare('SELECT syllabus_json FROM lms_classes WHERE id = ? LIMIT 1');
                $sChk->execute([$classId]);
                $curSyl = json_decode((string) ($sChk->fetchColumn() ?: '{}'), true);
                if (
                    !is_array($curSyl)
                    || ($curSyl['instructorName'] ?? '') !== 'Ban biên tập VNEconomics'
                    || ($curSyl['contactEmail'] ?? '') !== 'info.vneconomics@gmail.com'
                ) {
                    $pdo->prepare('UPDATE lms_classes SET syllabus_json = ?, updated_at = ? WHERE id = ?')
                        ->execute([json_encode($syllabus, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $now, $classId]);
                }
            }
            return;
        }
    } catch (Throwable) {
        return;
    }

    $pdo->prepare(
        'INSERT INTO lms_classes (id, owner_id, course_id, title, description, semester, join_code, cover_theme, enrollment_mode, status, allow_qa, syllabus_json, created_at, updated_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?, ?, ?)'
    )->execute([
        $classId,
        'MASTER_ADMIN',
        '000841',
        'Kinh tế Vĩ mô (000841) — Khóa học Mở Miễn phí',
        'Khóa học miễn phí chuẩn Đề cương Học phần 000841 (3 Tín chỉ • 7 Chương • Ngành Kinh tế số). Bao gồm tóm tắt lý thuyết & công thức KaTeX, Flashcards, Quiz trắc nghiệm chấm ngay từng chương, Bài tập Rubric 6 tiêu chí và Đề ôn tập tổng hợp cuối kỳ.',
        '3 Tín chỉ • 150 giờ • Miễn phí',
        'MACRO1',
        'ocean-indigo',
        'OPEN_CATALOG',
        'PUBLISHED',
        json_encode($syllabus, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        $now,
        $now,
    ]);

    $modules = [
        ['id' => 'pub_m00', 'title' => 'Tổng quan & Định hướng học tập (000841)', 'desc' => 'Giới thiệu học phần, lộ trình 7 tuần (150 giờ), kho dữ liệu vĩ mô chuẩn và quy chế chấm điểm 20–20–60.'],
        ['id' => 'pub_m01', 'title' => 'Chương 1: Khung phân tích Kinh tế Vĩ mô', 'desc' => 'Tuần 1 • 15 giờ (5g lý thuyết, 10g tự học) • CLO1, CLO5'],
        ['id' => 'pub_m02', 'title' => 'Chương 2: Đo lường Sản lượng Quốc gia', 'desc' => 'Tuần 2 • 15 giờ (5g lý thuyết, 10g tự học) • CLO1, CLO2, CLO4'],
        ['id' => 'pub_m03', 'title' => 'Chương 3: Tổng chi tiêu và Mô hình Số nhân', 'desc' => 'Tuần 3 • 15 giờ (5g lý thuyết, 10g tự học) • CLO1, CLO2, CLO4'],
        ['id' => 'pub_m04', 'title' => 'Chương 4: Thị trường Tiền tệ và Chính sách Tiền tệ', 'desc' => 'Tuần 4 • 15 giờ (5g lý thuyết, 10g tự học) • CLO1, CLO5'],
        ['id' => 'pub_m05', 'title' => 'Chương 5: Thị trường Ngoại hối và Cán cân Thanh toán', 'desc' => 'Tuần 5 • 15 giờ (5g lý thuyết, 10g tự học) • CLO1, CLO5'],
        ['id' => 'pub_m06', 'title' => 'Chương 6: Tổng cung, Tổng cầu và Cân bằng Vĩ mô', 'desc' => 'Tuần 6 • 35 giờ (10g lý thuyết, 25g tự học) • CLO1, CLO5'],
        ['id' => 'pub_m07', 'title' => 'Chương 7: Thất nghiệp và Lạm phát', 'desc' => 'Tuần 7 • 40 giờ (10g lý thuyết, 30g tự học) • CLO1, CLO2, CLO3, CLO5'],
    ];

    $mStmt = $pdo->prepare(
        'INSERT INTO lms_modules (id, class_id, title, description, sort_order, is_published, created_at, updated_at)
         VALUES (?, ?, ?, ?, ?, 1, ?, ?)'
    );
    foreach ($modules as $idx => $m) {
        $mStmt->execute([$m['id'], $classId, $m['title'], $m['desc'], $idx, $now, $now]);
    }

    $rubricText = "\n\n---\n📋 RUBRIC CHẤM ĐIỂM BÀI TẬP (6 tiêu chí theo Đề cương 000841):\n" .
        "• Format & trình bày (10%): Bố cục logic, font chữ nhất quán, không lỗi chính tả.\n" .
        "• Hiểu & đáp ứng yêu cầu (15%): Trả lời toàn diện, đúng trọng tâm câu hỏi.\n" .
        "• Áp dụng kiến thức đã học (20%): Vận dụng chính xác công thức & lý thuyết kinh tế vĩ mô.\n" .
        "• Phân tích, lập luận & tư duy (20%): Lập luận chặt chẽ, có nhận định cá nhân.\n" .
        "• Minh chứng & ví dụ thực tế (15%): Số liệu/ví dụ thực tế Việt Nam hoặc kinh tế số thuyết phục.\n" .
        "• Tính sáng tạo, trung thực (20%): Không sao chép 100% từ AI hoặc nguồn khác.";

    $items = array_merge($topic0Items, [
        // ================= CHƯƠNG 1 =================
        [
            'id' => 'pub_i01_art', 'mod' => 'pub_m01', 'type' => 'ARTICLE', 'min' => 15, 'sort' => 0,
            'title' => 'Bài giảng Chương 1: Khung phân tích Kinh tế Vĩ mô',
            'summary' => 'Vấn đề của kinh tế học, Vi mô vs Vĩ mô, mục tiêu & công cụ điều tiết vĩ mô, giáo trình chính.',
            'content' => "1. Vấn đề cơ bản của Kinh tế học:\nNghiên cứu cách xã hội phân bổ các nguồn lực khan hiếm để sản xuất hàng hóa/dịch vụ nhằm thỏa mãn nhu cầu vô hạn.\n\n2. Phân biệt Kinh tế học Vi mô và Vĩ mô:\n• Kinh tế Vi mô (Microeconomics): Nghiên cứu hành vi của từng chủ thể riêng lẻ (hộ gia đình, doanh nghiệp, từng thị trường cụ thể).\n• Kinh tế Vĩ mô (Macroeconomics): Nghiên cứu nền kinh tế như một tổng thể thông qua các biến số tổng hợp: GDP, tăng trưởng kinh tế, lạm phát ($\\pi$), thất nghiệp ($u$), lãi suất ($r$) và tỷ giá hối đoái ($e$).\n\n3. Khung phân tích Kinh tế học Vĩ mô:\n• Mục tiêu vĩ mô: Sản lượng cao & tăng trưởng bền vững; Việc làm đầy đủ (thất nghiệp thấp); Ổn định mức giá chung; Cán cân thanh toán và tỷ giá ổn định.\n• Công cụ điều tiết chính: Chính sách Tài khóa ($G, T$), Chính sách Tiền tệ ($M_s, i$), Chính sách Ngoại thương và Chính sách Thu nhập.\n\n4. Phương pháp nghiên cứu:\nKết hợp kinh tế học thực chứng (mô tả 'là gì', có thể kiểm chứng bằng số liệu) và kinh tế học chuẩn tắc (đưa ra khuyến nghị 'nên là gì').\n\n5. Tài liệu học tập chính (theo Đề cương 000841):\n• Giáo trình bắt buộc: N. Gregory Mankiw (dịch: Trương Đăng Thụy, 2022), Kinh tế học Vĩ mô, NXB Hồng Đức.\n• Tham khảo: Nguyễn Như Ý & cs. (2023), Kinh tế vĩ mô: Tóm tắt – Bài tập – Trắc nghiệm; Nguyễn Văn Ngọc (2016), Bài giảng Kinh tế vĩ mô (ĐH KTQD).",
            'config' => [],
        ],
        [
            'id' => 'pub_i01_fc', 'mod' => 'pub_m01', 'type' => 'FLASHCARDS', 'min' => 8, 'sort' => 1,
            'title' => 'Flashcards Chương 1: Khái niệm nền tảng Vĩ mô',
            'summary' => '4 thẻ lật ôn nhanh sự khác biệt Vi mô/Vĩ mô và Thực chứng/Chuẩn tắc.',
            'content' => '',
            'config' => [
                'flashcards' => [
                    ['id' => 'm1_fc1', 'front' => 'Kinh tế học Vĩ mô (Macroeconomics) nghiên cứu gì?', 'back' => 'Nghiên cứu nền kinh tế trên bình diện tổng thể: tổng sản lượng (GDP), tăng trưởng, lạm phát, thất nghiệp, chu kỳ kinh doanh và chính sách điều tiết của Nhà nước.'],
                    ['id' => 'm1_fc2', 'front' => 'Phân biệt Kinh tế học Thực chứng và Chuẩn tắc?', 'back' => 'Thực chứng (Positive): mô tả khách quan "là gì", kiểm chứng được. Chuẩn tắc (Normative): mang tính đánh giá chủ quan "nên là gì".'],
                    ['id' => 'm1_fc3', 'front' => '2 công cụ điều tiết vĩ mô trụ cột nhất của Chính phủ/NHTW là gì?', 'back' => 'Chính sách Tài khóa (thuế T và chi tiêu công G) và Chính sách Tiền tệ (cung tiền Ms và lãi suất).'],
                    ['id' => 'm1_fc4', 'front' => 'Chu kỳ kinh doanh (Business Cycle) gồm các pha nào?', 'back' => 'Mở rộng / Hưng thịnh (Expansion) → Đỉnh (Peak) → Suy thoái (Recession) → Đáy (Trough).'],
                ],
            ],
        ],
        [
            'id' => 'pub_i01_quiz', 'mod' => 'pub_m01', 'type' => 'PRACTICE_QUIZ', 'min' => 10, 'sort' => 2,
            'title' => 'Quiz Chương 1: Khung phân tích Vĩ mô (4 câu)',
            'summary' => 'Kiểm tra nhanh kiến thức Chương 1 (CLO1, CLO5).',
            'content' => '',
            'config' => [
                'passPercent' => 70,
                'questions' => [
                    [
                        'id' => 'm1_q1', 'type' => 'SINGLE_CHOICE',
                        'content' => 'Nội dung nào sau đây thuộc đối tượng nghiên cứu của Kinh tế học Vĩ mô?',
                        'options' => [
                            ['id' => 'a', 'text' => 'Quyết định định giá sản phẩm của một công ty sữa'],
                            ['id' => 'b', 'text' => 'Tỷ lệ lạm phát và tốc độ tăng trưởng GDP của Việt Nam năm 2026'],
                            ['id' => 'c', 'text' => 'Hành vi tối đa hóa lợi ích của hộ gia đình khi mua thực phẩm'],
                            ['id' => 'd', 'text' => 'Chi phí biên của một xưởng sản xuất giày'],
                        ],
                        'correctOptionIds' => ['b'],
                        'explanation' => 'Lạm phát và tăng trưởng GDP là các biến số tổng hợp của toàn bộ nền kinh tế (Kinh tế học Vĩ mô).',
                    ],
                    [
                        'id' => 'm1_q2', 'type' => 'SINGLE_CHOICE',
                        'content' => 'Phát biểu: "Chính phủ nên giảm thuế thu nhập doanh nghiệp để hỗ trợ các công ty khởi nghiệp kinh tế số" thuộc loại nào?',
                        'options' => [
                            ['id' => 'a', 'text' => 'Kinh tế học thực chứng'],
                            ['id' => 'b', 'text' => 'Kinh tế học chuẩn tắc'],
                            ['id' => 'c', 'text' => 'Đồng nhất thức kế toán'],
                            ['id' => 'd', 'text' => 'Quy luật cung cầu vi mô'],
                        ],
                        'correctOptionIds' => ['b'],
                        'explanation' => 'Phát biểu chứa khuyến nghị giá trị ("nên...") thuộc Kinh tế học chuẩn tắc.',
                    ],
                    [
                        'id' => 'm1_q3', 'type' => 'SINGLE_CHOICE',
                        'content' => 'Hai công cụ chủ yếu của Chính sách Tài khóa là:',
                        'options' => [
                            ['id' => 'a', 'text' => 'Tỷ lệ dự trữ bắt buộc và lãi suất chiết khấu'],
                            ['id' => 'b', 'text' => 'Chi tiêu chính phủ (G) và Thuế (T)'],
                            ['id' => 'c', 'text' => 'Tỷ giá hối đoái và hạn ngạch nhập khẩu'],
                            ['id' => 'd', 'text' => 'Nghiệp vụ thị trường mở và cung tiền'],
                        ],
                        'correctOptionIds' => ['b'],
                        'explanation' => 'Chính sách tài khóa do Chính phủ thực hiện thông qua ngân sách: chi tiêu công (G) và thuế (T).',
                    ],
                    [
                        'id' => 'm1_q4', 'type' => 'FILL_IN_BLANK',
                        'content' => 'Tác giả của giáo trình Kinh tế học Vĩ mô bắt buộc trong Đề cương 000841 là N. Gregory ___.',
                        'sampleAnswer' => 'Mankiw',
                        'explanation' => 'Giáo trình chính là N. Gregory Mankiw (2022), Kinh tế học Vĩ mô, NXB Hồng Đức.',
                    ],
                ],
            ],
        ],

        // ================= CHƯƠNG 2 =================
        [
            'id' => 'pub_i02_art', 'mod' => 'pub_m02', 'type' => 'ARTICLE', 'min' => 20, 'sort' => 0,
            'title' => 'Bài giảng Chương 2: Đo lường Sản lượng Quốc gia (GDP & GNP)',
            'summary' => 'Sơ đồ chu chuyển, 3 phương pháp tính GDP, phân biệt GDP/GNP, GDP thực vs danh nghĩa và các đồng nhất thức.',
            'content' => "1. Tổng sản phẩm quốc nội (GDP):\nLà giá trị thị trường của toàn bộ hàng hóa và dịch vụ CUỐI CÙNG được sản xuất ra TRONG PHẠM VI LÃNH THỔ một quốc gia trong một thời kỳ nhất định (thường là 1 năm).\n\n2. Công thức tính GDP theo phương pháp chi tiêu:\n$$GDP = C + I + G + NX = C + I + G + (X - M)$$\nTrong đó: $C$ (Tiêu dùng hộ gia đình), $I$ (Tổng đầu tư tư nhân), $G$ (Chi tiêu mua hàng hóa/dịch vụ của Chính phủ), $NX = X - M$ (Xuất khẩu ròng).\n\n3. Phân biệt GDP và GNP (GNI):\n$$GNP = GDP + NIA$$\nVới $NIA$ là Thu nhập yếu tố ròng từ nước ngoài (thu nhập công dân trong nước kiếm ở nước ngoài trừ đi thu nhập người nước ngoài kiếm trong nước). GDP tính theo lãnh thổ, còn GNP tính theo quốc tịch.\n\n4. GDP danh nghĩa, GDP thực và Chỉ số giảm phát GDP:\n• $GDP_n = \\sum P_t Q_t$ (tính theo giá hiện hành năm $t$).\n• $GDP_r = \\sum P_0 Q_t$ (tính theo giá cố định năm gốc $0$, phản ánh sản lượng thực).\n• Chỉ số giảm phát GDP: $$D_{GDP} = \\frac{GDP_n}{GDP_r} \\times 100$$\n• Tốc độ tăng trưởng kinh tế: $$g = \\frac{GDP_{r,t} - GDP_{r,t-1}}{GDP_{r,t-1}} \\times 100\\%$$\n\n5. Đồng nhất thức vĩ mô cơ bản:\nTừ $Y = C + I + G + X - M$ và $Y_d = Y - T = C + S$, ta rút ra:\n$$(S - I) + (T - G) = X - M$$",
            'config' => [],
        ],
        [
            'id' => 'pub_i02_fc', 'mod' => 'pub_m02', 'type' => 'FLASHCARDS', 'min' => 8, 'sort' => 1,
            'title' => 'Flashcards Chương 2: Công thức GDP, GNP & Chỉ tiêu',
            'summary' => '4 thẻ công thức trọng tâm hay ra thi giữa kỳ & cuối kỳ.',
            'content' => '',
            'config' => [
                'flashcards' => [
                    ['id' => 'm2_fc1', 'front' => 'Công thức tính GDP theo phương pháp chi tiêu?', 'back' => '$GDP = C + I + G + X - M$'],
                    ['id' => 'm2_fc2', 'front' => 'Sự khác nhau cốt lõi giữa GDP và GNP?', 'back' => 'GDP đo sản lượng theo PHẠM VI LÃNH THỔ; GNP đo sản lượng theo QUỐC TỊCH ($GNP = GDP + NIA$).'],
                    ['id' => 'm2_fc3', 'front' => 'Hàng hóa trung gian có tính vào GDP không?', 'back' => 'KHÔNG. Chỉ tính hàng hóa và dịch vụ CUỐI CÙNG để tránh tính trùng nhiều lần.'],
                    ['id' => 'm2_fc4', 'front' => 'Công thức Chỉ số giảm phát GDP ($D_{GDP}$)?', 'back' => '$D_{GDP} = \\frac{GDP_{\\text{danh nghĩa}}}{GDP_{\\text{thực}}} \\times 100$'],
                ],
            ],
        ],
        [
            'id' => 'pub_i02_quiz', 'mod' => 'pub_m02', 'type' => 'PRACTICE_QUIZ', 'min' => 12, 'sort' => 2,
            'title' => 'Quiz Chương 2: Đo lường Sản lượng Quốc gia (5 câu)',
            'summary' => 'Thực hành tính GDP, GNP, tăng trưởng thực và nhận diện khoản mục GDP.',
            'content' => '',
            'config' => [
                'passPercent' => 70,
                'questions' => [
                    [
                        'id' => 'm2_q1', 'type' => 'SINGLE_CHOICE',
                        'content' => 'Cho số liệu nền kinh tế (tỷ USD): $C = 500$, $I = 150$, $G = 200$, $X = 120$, $M = 100$. Giá trị $GDP$ theo phương pháp chi tiêu là:',
                        'options' => [
                            ['id' => 'a', 'text' => '850 tỷ USD'],
                            ['id' => 'b', 'text' => '870 tỷ USD'],
                            ['id' => 'c', 'text' => '970 tỷ USD'],
                            ['id' => 'd', 'text' => '1.070 tỷ USD'],
                        ],
                        'correctOptionIds' => ['b'],
                        'explanation' => '$GDP = C + I + G + (X - M) = 500 + 150 + 200 + (120 - 100) = 870$ tỷ USD.',
                    ],
                    [
                        'id' => 'm2_q2', 'type' => 'SINGLE_CHOICE',
                        'content' => 'Lợi nhuận của nhà máy Samsung đặt tại Bắc Ninh (Việt Nam) được tính vào:',
                        'options' => [
                            ['id' => 'a', 'text' => 'GDP của Việt Nam và GNP của Hàn Quốc'],
                            ['id' => 'b', 'text' => 'GNP của Việt Nam và GDP của Hàn Quốc'],
                            ['id' => 'c', 'text' => 'Cả GDP và GNP của Việt Nam'],
                            ['id' => 'd', 'text' => 'Không tính vào quốc gia nào'],
                        ],
                        'correctOptionIds' => ['a'],
                        'explanation' => 'Sản xuất trên lãnh thổ Việt Nam nên tính vào GDP Việt Nam; chủ sở hữu mang quốc tịch Hàn Quốc nên tính vào GNP Hàn Quốc.',
                    ],
                    [
                        'id' => 'm2_q3', 'type' => 'SINGLE_CHOICE',
                        'content' => 'Khoản mục nào sau đây KHÔNG được tính vào GDP năm hiện tại?',
                        'options' => [
                            ['id' => 'a', 'text' => 'Tiền mua một chiếc máy tính mới sản xuất trong năm'],
                            ['id' => 'b', 'text' => 'Chi tiêu của Chính phủ xây dựng tuyến đường cao tốc mới'],
                            ['id' => 'c', 'text' => 'Tiền trợ cấp thất nghiệp Chính phủ chi trả cho người dân'],
                            ['id' => 'd', 'text' => 'Dịch vụ tư vấn chuyển đổi số do doanh nghiệp trong nước cung cấp'],
                        ],
                        'correctOptionIds' => ['c'],
                        'explanation' => 'Trợ cấp (chi chuyển nhượng $Tr$) không tương ứng với việc sản xuất hàng hóa/dịch vụ mới nên không tính vào $G$ và không tính vào GDP.',
                    ],
                    [
                        'id' => 'm2_q4', 'type' => 'SINGLE_CHOICE',
                        'content' => 'Nếu $GDP_n = 1.200$ và $GDP_r = 1.000$ thì chỉ số giảm phát $D_{GDP}$ bằng:',
                        'options' => [
                            ['id' => 'a', 'text' => '83,3'],
                            ['id' => 'b', 'text' => '100'],
                            ['id' => 'c', 'text' => '120'],
                            ['id' => 'd', 'text' => '200'],
                        ],
                        'correctOptionIds' => ['c'],
                        'explanation' => '$D_{GDP} = (1200 / 1000) \\times 100 = 120$.',
                    ],
                    [
                        'id' => 'm2_q5', 'type' => 'FILL_IN_BLANK',
                        'content' => 'Để đo lường tốc độ tăng trưởng kinh tế thực sự loại trừ yếu tố giá, các nhà kinh tế sử dụng GDP ___.',
                        'sampleAnswer' => 'thực',
                        'explanation' => 'GDP thực (Real GDP) được tính theo giá cố định năm gốc để phản ánh biến động sản lượng thực tế.',
                    ],
                ],
            ],
        ],

        // ================= CHƯƠNG 3 =================
        [
            'id' => 'pub_i03_art', 'mod' => 'pub_m03', 'type' => 'ARTICLE', 'min' => 20, 'sort' => 0,
            'title' => 'Bài giảng Chương 3: Tổng chi tiêu và Mô hình Số nhân',
            'summary' => 'Hàm tiêu dùng C, tiết kiệm S, tổng chi tiêu dự kiến AD, sản lượng cân bằng và công thức số nhân chi tiêu.',
            'content' => "1. Hàm Tiêu dùng ($C$) và Tiết kiệm ($S$):\n$$C = C_0 + C_m \\cdot Y_d \\quad \\text{và} \\quad S = -C_0 + S_m \\cdot Y_d$$\nTrong đó: $Y_d = Y - T$ là thu nhập khả dụng; $C_m = MPC = \\frac{\\Delta C}{\\Delta Y_d}$ là khuynh hướng tiêu dùng biên ($0 < C_m < 1$); $S_m = MPS = 1 - C_m$.\n\n2. Các thành phần khác của Tổng chi tiêu ($AD$):\n• Đầu tư: $I = I_0 + I_m Y$ (hoặc $I = I_0$ tự định).\n• Chi tiêu Chính phủ: $G = G_0$; Thuế ròng: $T = T_0 + tY$.\n• Xuất khẩu $X = X_0$ và Nhập khẩu $M = M_0 + M_m Y$.\n\n3. Điều kiện cân bằng sản lượng quốc gia (Keynes):\n$$Y = AD = C + I + G + X - M$$\n\n4. Mô hình Số nhân chi tiêu ($k$):\nKhi tổng chi tiêu tự định thay đổi một lượng $\\Delta AD_0$, sản lượng cân bằng thay đổi gấp $k$ lần:\n$$\\Delta Y = k \\cdot \\Delta AD_0 \\quad \\text{với} \\quad k = \\frac{1}{1 - C_m(1 - t) + M_m}$$\n• Trong nền kinh tế giản đơn (không thuế, không ngoại thương): $k = \\frac{1}{1 - C_m}$.\n• Số nhân thuế tự định: $k_T = -C_m \\cdot k$ (tác động ngược chiều và nhỏ hơn số nhân chi tiêu công $k$).",
            'config' => [],
        ],
        [
            'id' => 'pub_i03_quiz', 'mod' => 'pub_m03', 'type' => 'PRACTICE_QUIZ', 'min' => 12, 'sort' => 1,
            'title' => 'Quiz Chương 3: Tổng chi tiêu & Số nhân (4 câu)',
            'summary' => 'Luyện tính $MPC$, số nhân chi tiêu $k$ và sản lượng cân bằng $Y^*$.',
            'content' => '',
            'config' => [
                'passPercent' => 70,
                'questions' => [
                    [
                        'id' => 'm3_q1', 'type' => 'SINGLE_CHOICE',
                        'content' => 'Trong nền kinh tế đóng không có thuế theo thu nhập, nếu khuynh hướng tiêu dùng biên $C_m = 0{,}8$ thì số nhân chi tiêu $k$ bằng:',
                        'options' => [
                            ['id' => 'a', 'text' => '2,5'],
                            ['id' => 'b', 'text' => '4'],
                            ['id' => 'c', 'text' => '5'],
                            ['id' => 'd', 'text' => '8'],
                        ],
                        'correctOptionIds' => ['c'],
                        'explanation' => '$k = \\frac{1}{1 - C_m} = \\frac{1}{1 - 0{,}8} = 5$.',
                    ],
                    [
                        'id' => 'm3_q2', 'type' => 'SINGLE_CHOICE',
                        'content' => 'Với số nhân $k = 4$, nếu Chính phủ tăng chi tiêu công $\\Delta G = +50$ tỷ đồng thì sản lượng cân bằng $Y$ sẽ thay đổi:',
                        'options' => [
                            ['id' => 'a', 'text' => 'Tăng 50 tỷ đồng'],
                            ['id' => 'b', 'text' => 'Tăng 200 tỷ đồng'],
                            ['id' => 'c', 'text' => 'Giảm 200 tỷ đồng'],
                            ['id' => 'd', 'text' => 'Tăng 12,5 tỷ đồng'],
                        ],
                        'correctOptionIds' => ['b'],
                        'explanation' => '$\\Delta Y = k \\cdot \\Delta G = 4 \\times 50 = +200$ tỷ đồng.',
                    ],
                    [
                        'id' => 'm3_q3', 'type' => 'SINGLE_CHOICE',
                        'content' => 'Cho hàm tiêu dùng $C = 100 + 0{,}75Y_d$. Khi $Y_d = 400$, tiết kiệm cá nhân $S$ bằng:',
                        'options' => [
                            ['id' => 'a', 'text' => '0'],
                            ['id' => 'b', 'text' => '100'],
                            ['id' => 'c', 'text' => '300'],
                            ['id' => 'd', 'text' => '400'],
                        ],
                        'correctOptionIds' => ['a'],
                        'explanation' => '$C = 100 + 0{,}75(400) = 400 \\Rightarrow S = Y_d - C = 400 - 400 = 0$.',
                    ],
                    [
                        'id' => 'm3_q4', 'type' => 'SINGLE_CHOICE',
                        'content' => 'Khi khuynh hướng nhập khẩu biên ($M_m$) tăng lên, giá trị của số nhân chi tiêu $k$ trong nền kinh tế mở sẽ:',
                        'options' => [
                            ['id' => 'a', 'text' => 'Tăng lên'],
                            ['id' => 'b', 'text' => 'Giảm xuống'],
                            ['id' => 'c', 'text' => 'Không đổi'],
                            ['id' => 'd', 'text' => 'Bằng vô cùng'],
                        ],
                        'correctOptionIds' => ['b'],
                        'explanation' => 'Mẫu số $1 - C_m(1-t) + M_m$ lớn hơn nên số nhân $k$ giảm (một phần chi tiêu rò rỉ ra nước ngoài qua nhập khẩu).',
                    ],
                ],
            ],
        ],
        [
            'id' => 'pub_i03_assign', 'mod' => 'pub_m03', 'type' => 'ASSIGNMENT', 'min' => 30, 'sort' => 2,
            'title' => 'Bài tập 1 (20% Quá trình — Tuần 1–9): Phân tích GDP & Số nhân tài khóa Việt Nam',
            'summary' => 'Nộp link Google Docs / Canva phân tích đóng góp của C, I, G, NX vào tăng trưởng GDP Việt Nam gần nhất.',
            'content' => "Đề bài (Đóng góp CLO1, CLO2, CLO3, CLO4, CLO5):\n1. Thu thập số liệu tăng trưởng GDP Việt Nam 2 năm gần nhất (từ Tổng cục Thống kê GSO).\n2. Chỉ ra động lực tăng trưởng chính thuộc nhóm nào trong công thức $GDP = C + I + G + (X - M)$ và tác động của kinh tế số / thương mại điện tử đến tiêu dùng $C$.\n3. Giả sử $C_m = 0{,}75$, thuế suất $t = 0{,}2$, $M_m = 0{,}1$: tính số nhân chi tiêu $k$ và bình luận hiệu quả của gói kích cầu đầu tư công ($\\Delta G > 0$)." . $rubricText,
            'config' => [
                'maxPoints' => 10,
                'submissionHint' => 'Dán link Google Docs / Google Drive / Canva (bật quyền Ai có liên kết đều xem được)...',
                'rubric' => $rubricStruct,
            ],
        ],

        // ================= CHƯƠNG 4 =================
        [
            'id' => 'pub_i04_art', 'mod' => 'pub_m04', 'type' => 'ARTICLE', 'min' => 20, 'sort' => 0,
            'title' => 'Bài giảng Chương 4: Thị trường Tiền tệ & Chính sách Tiền tệ',
            'summary' => 'Chức năng tiền, hệ thống NHTM, số nhân tiền tệ, 3 công cụ của NHTW và cân bằng lãi suất.',
            'content' => "1. Chức năng & Khối tiền tệ:\n• 3 chức năng: Phương tiện trao đổi, Đơn vị đo lường giá trị, Phương tiện cất giữ giá trị.\n• Tiền cơ sở $H$ (tiền mặt ngoài NH + dự trữ); Cung tiền $M_1$ (tiền mặt + tiền gửi không kỳ hạn).\n\n2. Hệ thống Ngân hàng Thương mại & Số nhân tiền ($k_M$):\n$$M_s = k_M \\cdot H \\quad \\text{với} \\quad k_M = \\frac{1 + c}{c + r}$$\n(Nếu không giữ tiền mặt $c = 0$, số nhân tiền giản đơn là $k_M = \\frac{1}{r}$, với $r$ là tỷ lệ dự trữ).\n\n3. Ba công cụ Chính sách Tiền tệ của Ngân hàng Trung ương (NHTW):\n• Nghiệp vụ thị trường mở (OMO): Mua trái phiếu $\\Rightarrow$ tăng $H$ & $M_s$ (mở rộng); Bán trái phiếu $\\Rightarrow$ giảm $M_s$ (thắt chặt).\n• Tỷ lệ dự trữ bắt buộc ($r_b$): Giảm $r_b$ $\\Rightarrow$ tăng $k_M$ & $M_s$.\n• Lãi suất chiết khấu ($i_d$): Giảm $i_d$ $\\Rightarrow$ khuyến khích NHTM vay vốn, tăng $M_s$.\n\n4. Cân bằng thị trường tiền tệ & Cơ chế truyền dẫn:\nCầu tiền $M_d = f(Y, i)$ (tỷ lệ thuận với thu nhập $Y$, nghịch với lãi suất $i$). Khi $M_s$ tăng $\\Rightarrow$ lãi suất $i$ giảm $\\Rightarrow$ đầu tư $I$ tăng $\\Rightarrow$ tổng cầu $AD$ và sản lượng $Y$ tăng.",
            'config' => [],
        ],
        [
            'id' => 'pub_i04_fc', 'mod' => 'pub_m04', 'type' => 'FLASHCARDS', 'min' => 8, 'sort' => 1,
            'title' => 'Flashcards Chương 4: Ngân hàng Trung ương & Chính sách Tiền tệ',
            'summary' => '4 thẻ nhớ nhanh cơ chế OMO, số nhân tiền và lãi suất.',
            'content' => '',
            'config' => [
                'flashcards' => [
                    ['id' => 'm4_fc1', 'front' => 'NHTW MUA trái phiếu chính phủ trên thị trường mở (OMO) làm cung tiền đổi thế nào?', 'back' => 'NHTW bơm tiền ra nền kinh tế $\\Rightarrow$ Tiền cơ sở $H$ tăng $\\Rightarrow$ Cung tiền $M_s$ TĂNG, lãi suất giảm.'],
                    ['id' => 'm4_fc2', 'front' => 'Số nhân tiền tệ giản đơn khi tỷ lệ dự trữ $r = 10\\%$ là bao nhiêu?', 'back' => '$k_M = \\frac{1}{r} = \\frac{1}{0{,}1} = 10$.'],
                    ['id' => 'm4_fc3', 'front' => 'Chính sách tiền tệ THẮT CHẶT dùng khi nào?', 'back' => 'Khi nền kinh tế tăng trưởng nóng, lạm phát cao: NHTW bán trái phiếu, tăng lãi suất, tăng dự trữ bắt buộc để giảm $M_s$.'],
                    ['id' => 'm4_fc4', 'front' => 'Cầu tiền ($M_d$) phụ thuộc vào 2 biến số chính nào?', 'back' => 'Đồng biến với thu nhập/sản lượng $Y$ (động cơ giao dịch) và nghịch biến với lãi suất $i$ (chi phí cơ hội giữ tiền).'],
                ],
            ],
        ],
        [
            'id' => 'pub_i04_quiz', 'mod' => 'pub_m04', 'type' => 'PRACTICE_QUIZ', 'min' => 10, 'sort' => 2,
            'title' => 'Quiz Chương 4: Thị trường Tiền tệ (4 câu)',
            'summary' => 'Luyện tập về công cụ NHTW, số nhân tiền và lãi suất cân bằng.',
            'content' => '',
            'config' => [
                'passPercent' => 70,
                'questions' => [
                    [
                        'id' => 'm4_q1', 'type' => 'SINGLE_CHOICE',
                        'content' => 'Để thực hiện chính sách tiền tệ MỞ RỘNG nhằm kích thích kinh tế, Ngân hàng Trung ương nên:',
                        'options' => [
                            ['id' => 'a', 'text' => 'Bán trái phiếu chính phủ trên thị trường mở'],
                            ['id' => 'b', 'text' => 'Tăng tỷ lệ dự trữ bắt buộc'],
                            ['id' => 'c', 'text' => 'Mua trái phiếu chính phủ và hạ lãi suất chiết khấu'],
                            ['id' => 'd', 'text' => 'Tăng thuế giá trị gia tăng (VAT)'],
                        ],
                        'correctOptionIds' => ['c'],
                        'explanation' => 'Mua trái phiếu (OMO) và hạ lãi suất chiết khấu giúp bơm tiền vào lưu thông, mở rộng cung tiền $M_s$.',
                    ],
                    [
                        'id' => 'm4_q2', 'type' => 'SINGLE_CHOICE',
                        'content' => 'Giả sử dân chúng không giữ tiền mặt ($c=0$), tỷ lệ dự trữ bắt buộc là $20\\%$ và các NHTM không giữ dự trữ dôi dư. Khi NHTW bơm thêm $100$ tỷ đồng tiền cơ sở, cung tiền tăng tối đa:',
                        'options' => [
                            ['id' => 'a', 'text' => '200 tỷ đồng'],
                            ['id' => 'b', 'text' => '500 tỷ đồng'],
                            ['id' => 'c', 'text' => '1.000 tỷ đồng'],
                            ['id' => 'd', 'text' => '20 tỷ đồng'],
                        ],
                        'correctOptionIds' => ['b'],
                        'explanation' => '$k_M = 1 / 0{,}2 = 5 \\Rightarrow \\Delta M_s = 5 \\times 100 = 500$ tỷ đồng.',
                    ],
                    [
                        'id' => 'm4_q3', 'type' => 'SINGLE_CHOICE',
                        'content' => 'Khi lãi suất thị trường tăng lên, lượng cầu tiền ($M_d$) sẽ:',
                        'options' => [
                            ['id' => 'a', 'text' => 'Giảm xuống vì chi phí cơ hội của việc giữ tiền mặt tăng'],
                            ['id' => 'b', 'text' => 'Tăng lên'],
                            ['id' => 'c', 'text' => 'Không thay đổi'],
                            ['id' => 'd', 'text' => 'Bằng 0'],
                        ],
                        'correctOptionIds' => ['a'],
                        'explanation' => 'Lãi suất là chi phí cơ hội của việc nắm giữ tiền mặt; lãi suất càng cao người dân càng gửi tiết kiệm/mua trái phiếu nhiều hơn.',
                    ],
                    [
                        'id' => 'm4_q4', 'type' => 'SINGLE_CHOICE',
                        'content' => 'Trong mô hình IS–LM, đường LM biểu thị các tổ hợp giữa lãi suất ($i$) và sản lượng ($Y$) sao cho:',
                        'options' => [
                            ['id' => 'a', 'text' => 'Thị trường hàng hóa cân bằng'],
                            ['id' => 'b', 'text' => 'Thị trường tiền tệ cân bằng ($M_d = M_s$)'],
                            ['id' => 'c', 'text' => 'Thị trường lao động cân bằng'],
                            ['id' => 'd', 'text' => 'Ngân sách nhà nước cân bằng'],
                        ],
                        'correctOptionIds' => ['b'],
                        'explanation' => 'Đường IS biểu thị cân bằng thị trường hàng hóa, còn đường LM biểu thị cân bằng thị trường tiền tệ.',
                    ],
                ],
            ],
        ],

        // ================= CHƯƠNG 5 =================
        [
            'id' => 'pub_i05_art', 'mod' => 'pub_m05', 'type' => 'ARTICLE', 'min' => 15, 'sort' => 0,
            'title' => 'Bài giảng Chương 5: Thị trường Ngoại hối & Cán cân Thanh toán',
            'summary' => 'Tỷ giá hối đoái danh nghĩa & thực, cơ chế cung–cầu ngoại tệ và cấu trúc Cán cân thanh toán (BOP).',
            'content' => "1. Tỷ giá hối đoái (Exchange Rate):\n• Tỷ giá danh nghĩa ($e$): Giá của một đơn vị ngoại tệ tính bằng nội tệ (VD: $e = 25.000\\text{ VND/USD}$). Khi $e$ tăng, nội tệ giảm giá (mất giá), khuyến khích xuất khẩu và hạn chế nhập khẩu.\n• Tỷ giá thực ($e_r$): Đo lường sức cạnh tranh hàng hóa giữa hai nước:\n$$e_r = e \\cdot \\frac{P^*}{P}$$\nTrong đó $P^*$ là mức giá nước ngoài, $P$ là mức giá trong nước.\n\n2. Cân bằng trên thị trường ngoại hối:\n• Cung ngoại tệ: Xuất khẩu hàng hóa/dịch vụ, dòng vốn đầu tư nước ngoài (FDI, FII), kiều hối, du lịch quốc tế đến.\n• Cầu ngoại tệ: Nhập khẩu hàng hóa/dịch vụ, đầu tư ra nước ngoài, du học/du lịch ra nước ngoài.\n• Các chế độ tỷ giá: Thả nổi hoàn toàn, Cố định, và Thả nổi có quản lý (Việt Nam áp dụng tỷ giá trung tâm kèm biên độ).\n\n3. Cán cân thanh toán quốc tế (BOP):\n$$BOP = CA + KA$$\n• Cán cân vãng lai ($CA$): Xuất nhập khẩu hàng hóa, dịch vụ, thu nhập đầu tư, chuyển giao vãng lai (kiều hối).\n• Cán cân vốn & tài chính ($KA$): Dòng vốn FDI, FII, vay/trả nợ nước ngoài.\n• Khi $BOP > 0$ (thặng dư): Dự trữ ngoại hối quốc gia tăng lên.",
            'config' => [],
        ],
        [
            'id' => 'pub_i05_quiz', 'mod' => 'pub_m05', 'type' => 'PRACTICE_QUIZ', 'min' => 10, 'sort' => 1,
            'title' => 'Quiz Chương 5: Ngoại hối & Cán cân Thanh toán (4 câu)',
            'summary' => 'Kiểm tra hiểu biết về tỷ giá $e$, tỷ giá thực $e_r$ và cán cân $BOP$.',
            'content' => '',
            'config' => [
                'passPercent' => 70,
                'questions' => [
                    [
                        'id' => 'm5_q1', 'type' => 'SINGLE_CHOICE',
                        'content' => 'Khi tỷ giá $e$ tăng từ $24.000$ lên $25.500$ VND/USD (các yếu tố khác không đổi), tác động trực tiếp đến thương mại Việt Nam là:',
                        'options' => [
                            ['id' => 'a', 'text' => 'Khuyến khích xuất khẩu, hạn chế nhập khẩu'],
                            ['id' => 'b', 'text' => 'Hạn chế xuất khẩu, khuyến khích nhập khẩu'],
                            ['id' => 'c', 'text' => 'Không ảnh hưởng đến xuất nhập khẩu'],
                            ['id' => 'd', 'text' => 'Làm VND lên giá so với USD'],
                        ],
                        'correctOptionIds' => ['a'],
                        'explanation' => 'VND giảm giá làm hàng Việt Nam rẻ hơn tương đối bằng USD (tăng xuất khẩu) và hàng nhập khẩu đắt hơn bằng VND (giảm nhập khẩu).',
                    ],
                    [
                        'id' => 'm5_q2', 'type' => 'SINGLE_CHOICE',
                        'content' => 'Hoạt động nào sau đây tạo ra CUNG ngoại tệ trên thị trường ngoại hối Việt Nam?',
                        'options' => [
                            ['id' => 'a', 'text' => 'Doanh nghiệp Việt Nam nhập khẩu linh kiện từ Nhật Bản'],
                            ['id' => 'b', 'text' => 'Sinh viên Việt Nam đóng học phí du học tại Úc'],
                            ['id' => 'c', 'text' => 'Tập đoàn nước ngoài đầu tư FDI xây nhà máy tại Việt Nam'],
                            ['id' => 'd', 'text' => 'Người Việt đi du lịch châu Âu'],
                        ],
                        'correctOptionIds' => ['c'],
                        'explanation' => 'Dòng vốn FDI chảy vào Việt Nam làm tăng lượng ngoại tệ cung ứng trên thị trường trong nước.',
                    ],
                    [
                        'id' => 'm5_q3', 'type' => 'SINGLE_CHOICE',
                        'content' => 'Lượng kiều hối người Việt ở nước ngoài gửi về gia đình được hạch toán vào mục nào của Cán cân thanh toán?',
                        'options' => [
                            ['id' => 'a', 'text' => 'Cán cân vãng lai (CA)'],
                            ['id' => 'b', 'text' => 'Cán cân vốn (KA)'],
                            ['id' => 'c', 'text' => 'Sai số thống kê'],
                            ['id' => 'd', 'text' => 'Không được ghi nhận'],
                        ],
                        'correctOptionIds' => ['a'],
                        'explanation' => 'Kiều hối là chuyển giao vãng lai ròng, nằm trong Cán cân vãng lai (Current Account — CA).',
                    ],
                    [
                        'id' => 'm5_q4', 'type' => 'SINGLE_CHOICE',
                        'content' => 'Nếu cán cân thanh toán thặng dư ($BOP > 0$) trong chế độ tỷ giá cố định, Ngân hàng Trung ương sẽ:',
                        'options' => [
                            ['id' => 'a', 'text' => 'Mua ngoại tệ vào, làm tăng dự trữ ngoại hối'],
                            ['id' => 'b', 'text' => 'Bán ngoại tệ ra, làm giảm dự trữ ngoại hối'],
                            ['id' => 'c', 'text' => 'Ngừng giao dịch ngoại tệ'],
                            ['id' => 'd', 'text' => 'Đóng cửa xuất khẩu'],
                        ],
                        'correctOptionIds' => ['a'],
                        'explanation' => 'Cung ngoại tệ vượt cầu nên NHTW mua ngoại tệ để giữ tỷ giá cố định, qua đó tăng dự trữ ngoại hối.',
                    ],
                ],
            ],
        ],

        // ================= CHƯƠNG 6 =================
        [
            'id' => 'pub_i06_art', 'mod' => 'pub_m06', 'type' => 'ARTICLE', 'min' => 25, 'sort' => 0,
            'title' => 'Bài giảng Chương 6: Tổng cung (AS), Tổng cầu (AD) và Cân bằng Vĩ mô',
            'summary' => 'Đường AD, đường SAS ngắn hạn, LAS dài hạn tại sản lượng tiềm năng Yp và phân tích cú sốc vĩ mô.',
            'content' => "1. Đường Tổng cầu ($AD$):\nBiểu thị mối quan hệ nghịch biến giữa mức giá chung ($P$) và tổng lượng hàng hóa/dịch vụ được yêu cầu ($Y$) do 3 hiệu ứng: Hiệu ứng của cải, Hiệu ứng lãi suất và Hiệu ứng tỷ giá.\n• Các yếu tố làm $AD$ dịch chuyển sang phải: Tăng $C, I, G, X$, giảm thuế $T$, mở rộng cung tiền $M_s$.\n\n2. Đường Tổng cung ($AS$):\n• Tổng cung dài hạn ($LAS$): Đường thẳng đứng tại mức sản lượng tiềm năng $Y_p$ (không phụ thuộc vào mức giá $P$, chỉ dịch chuyển khi thay đổi lao động $L$, vốn $K$, tài nguyên $R$, công nghệ & chuyển đổi số $T$).\n• Tổng cung ngắn hạn ($SAS$): Dốc lên do tiền lương danh nghĩa và giá cả cứng nhắc trong ngắn hạn. Cú sốc cung bất lợi (giá dầu/nguyên liệu tăng) làm $SAS$ dịch chuyển sang trái (gây suy thoái kèm lạm phát).\n\n3. Cân bằng Vĩ mô và Khoảng cách sản lượng:\n• Khi $Y < Y_p$: Suy thoái (khoảng cách suy thoái) $\\Rightarrow$ Chính phủ dùng chính sách mở rộng (tăng $G$, giảm $T$, tăng $M_s$) kéo $AD$ sang phải.\n• Khi $Y > Y_p$: Tăng trưởng nóng (lạm phát cao) $\\Rightarrow$ Dùng chính sách thắt chặt kéo $AD$ sang trái.",
            'config' => [],
        ],
        [
            'id' => 'pub_i06_assign', 'mod' => 'pub_m06', 'type' => 'ASSIGNMENT', 'min' => 35, 'sort' => 1,
            'title' => 'Bài tập Giữa kỳ (20% — Tuần 5–7): Phân tích cú sốc AS–AD & Chính sách điều tiết',
            'summary' => 'Nộp link bài phân tích (Docs/Slides) về một cú sốc cung hoặc cầu thực tế và giải pháp tài khóa – tiền tệ.',
            'content' => "Đề bài Giữa kỳ (Đóng góp CLO3, CLO4, CLO5):\n1. Chọn 1 tình huống vĩ mô thực tế (VD: Giá năng lượng toàn cầu tăng mạnh, hoặc NHTW hạ lãi suất điều hành hỗ trợ doanh nghiệp chuyển đổi số).\n2. Sử dụng mô hình Tổng cung – Tổng cầu ($AS - AD$) vẽ sơ đồ và giải thích sự thay đổi của mức giá chung $P$ và sản lượng $Y$ trong ngắn hạn.\n3. Đề xuất phối hợp Chính sách Tài khóa và Chính sách Tiền tệ để ổn định kinh tế vĩ mô, đồng thời nêu khuyến nghị cho doanh nghiệp kinh tế số." . $rubricText,
            'config' => [
                'maxPoints' => 10,
                'submissionHint' => 'Dán link Google Docs / Canva Slides / Google Drive (chế độ công khai xem)...',
                'rubric' => $rubricStruct,
            ],
        ],
        [
            'id' => 'pub_i06_quiz', 'mod' => 'pub_m06', 'type' => 'PRACTICE_QUIZ', 'min' => 10, 'sort' => 2,
            'title' => 'Quiz Chương 6: Tổng cung – Tổng cầu (4 câu)',
            'summary' => 'Kiểm tra nhận diện dịch chuyển đường AD, SAS và LAS.',
            'content' => '',
            'config' => [
                'passPercent' => 70,
                'questions' => [
                    [
                        'id' => 'm6_q1', 'type' => 'SINGLE_CHOICE',
                        'content' => 'Đường Tổng cung dài hạn ($LAS$) có dạng:',
                        'options' => [
                            ['id' => 'a', 'text' => 'Dốc xuống từ trái sang phải'],
                            ['id' => 'b', 'text' => 'Nằm ngang'],
                            ['id' => 'c', 'text' => 'Thẳng đứng tại mức sản lượng tiềm năng $Y_p$'],
                            ['id' => 'd', 'text' => 'Dốc lên với độ dốc 45 độ'],
                        ],
                        'correctOptionIds' => ['c'],
                        'explanation' => 'Trong dài hạn, sản lượng chỉ phụ thuộc vào năng lực sản xuất thực ($K, L, R, T$) nên $LAS$ thẳng đứng tại $Y_p$.',
                    ],
                    [
                        'id' => 'm6_q2', 'type' => 'SINGLE_CHOICE',
                        'content' => 'Cú sốc giá dầu thế giới tăng đột biến làm đường nào dịch chuyển và gây hệ quả gì trong ngắn hạn?',
                        'options' => [
                            ['id' => 'a', 'text' => 'SAS dịch chuyển sang trái: sản lượng giảm và mức giá chung tăng'],
                            ['id' => 'b', 'text' => 'AD dịch chuyển sang phải: sản lượng tăng và mức giá tăng'],
                            ['id' => 'c', 'text' => 'SAS dịch chuyển sang phải: sản lượng tăng và giá giảm'],
                            ['id' => 'd', 'text' => 'LAS dịch chuyển sang phải'],
                        ],
                        'correctOptionIds' => ['a'],
                        'explanation' => 'Chi phí đầu vào tăng làm $SAS$ dịch trái, gây lạm phát đình đốn (giá tăng, sản lượng giảm).',
                    ],
                    [
                        'id' => 'm6_q3', 'type' => 'SINGLE_CHOICE',
                        'content' => 'Ứng dụng mạnh mẽ AI và chuyển đổi số giúp nâng cao năng suất lao động toàn xã hội sẽ làm:',
                        'options' => [
                            ['id' => 'a', 'text' => 'Đường LAS dịch chuyển sang phải (tăng sản lượng tiềm năng $Y_p$)'],
                            ['id' => 'b', 'text' => 'Đường LAS dịch chuyển sang trái'],
                            ['id' => 'c', 'text' => 'Đường AD dịch chuyển sang trái'],
                            ['id' => 'd', 'text' => 'Không tác động đến năng lực sản xuất'],
                        ],
                        'correctOptionIds' => ['a'],
                        'explanation' => 'Tiến bộ công nghệ ($T$) mở rộng năng lực sản xuất dài hạn nên $LAS$ dịch phải.',
                    ],
                    [
                        'id' => 'm6_q4', 'type' => 'SINGLE_CHOICE',
                        'content' => 'Khi nền kinh tế đang suy thoái ($Y < Y_p$), giải pháp nào đẩy đường $AD$ dịch chuyển sang phải?',
                        'options' => [
                            ['id' => 'a', 'text' => 'Tăng thuế thu nhập cá nhân'],
                            ['id' => 'b', 'text' => 'Cắt giảm chi tiêu đầu tư công'],
                            ['id' => 'c', 'text' => 'Giảm thuế và mở rộng cung tiền'],
                            ['id' => 'd', 'text' => 'Tăng lãi suất điều hành'],
                        ],
                        'correctOptionIds' => ['c'],
                        'explanation' => 'Giảm thuế và mở rộng cung tiền là chính sách kích cầu mở rộng, đẩy $AD$ sang phải.',
                    ],
                ],
            ],
        ],

        // ================= CHƯƠNG 7 =================
        [
            'id' => 'pub_i07_art', 'mod' => 'pub_m07', 'type' => 'ARTICLE', 'min' => 25, 'sort' => 0,
            'title' => 'Bài giảng Chương 7: Thất nghiệp và Lạm phát',
            'summary' => 'Thất nghiệp tự nhiên, cung–cầu lao động, lạm phát cầu kéo vs chi phí đẩy, hiệu ứng Fisher và đường cong Phillips.',
            'content' => "1. Thất nghiệp và Thất nghiệp tự nhiên ($u_n$):\n• Tỷ lệ thất nghiệp: $$u = \\frac{\\text{Số người thất nghiệp}}{\\text{Lực lượng lao động}} \\times 100\\%$$\n• Các loại thất nghiệp: Thất nghiệp cọ xát (tìm việc), Thất nghiệp cơ cấu (lệch kỹ năng/công nghệ, tiền lương cứng nhắc do lương tối thiểu/công đoàn) và Thất nghiệp chu kỳ (do suy thoái).\n• Thất nghiệp tự nhiên = Thất nghiệp cọ xát + Thất nghiệp cơ cấu.\n\n2. Lạm phát ($\\pi$) và phân loại:\n• Tỷ lệ lạm phát theo CPI: $$\\pi_t = \\frac{CPI_t - CPI_{t-1}}{CPI_{t-1}} \\times 100\\%$$\n• Lạm phát do cầu kéo: $AD$ tăng nhanh vượt $Y_p$.\n• Lạm phát do chi phí đẩy (và lạm phát đình đốn — Stagflation): $SAS$ dịch trái làm giá tăng đồng thời sản lượng giảm, thất nghiệp tăng.\n\n3. Lãi suất và Lạm phát (Phương trình Fisher):\n$$i = r + \\pi \\quad \\Longleftrightarrow \\quad r = i - \\pi$$\n(Lãi suất thực $r$ bằng lãi suất danh nghĩa $i$ trừ tỷ lệ lạm phát $\\pi$).\n\n4. Mối quan hệ Lạm phát và Thất nghiệp (Đường cong Phillips):\n• Ngắn hạn: Có sự đánh đổi ngược chiều giữa lạm phát và thất nghiệp.\n• Dài hạn: Đường cong Phillips thẳng đứng tại tỷ lệ thất nghiệp tự nhiên $u_n$ (không còn sự đánh đổi).",
            'config' => [],
        ],
        [
            'id' => 'pub_i07_fc', 'mod' => 'pub_m07', 'type' => 'FLASHCARDS', 'min' => 8, 'sort' => 1,
            'title' => 'Flashcards Chương 7: Thất nghiệp, Lạm phát & Phillips',
            'summary' => '4 thẻ trọng tâm về Phương trình Fisher, Stagflation và đường Phillips.',
            'content' => '',
            'config' => [
                'flashcards' => [
                    ['id' => 'm7_fc1', 'front' => 'Phương trình Fisher liên hệ lãi suất danh nghĩa ($i$), lãi suất thực ($r$) và lạm phát ($\\pi$)?', 'back' => '$i = r + \\pi$ hay $r = i - \\pi$.'],
                    ['id' => 'm7_fc2', 'front' => 'Lạm phát đình đốn (Stagflation) là gì?', 'back' => 'Tình trạng nền kinh tế vừa bị lạm phát cao (giá tăng) vừa bị suy thoái (sản lượng giảm, thất nghiệp tăng), thường do cú sốc cung bất lợi ($SAS$ dịch trái).'],
                    ['id' => 'm7_fc3', 'front' => 'Thất nghiệp tự nhiên ($u_n$) gồm hai thành phần nào?', 'back' => 'Thất nghiệp cọ xát (tạm thời khi chuyển việc) + Thất nghiệp cơ cấu (do thay đổi cơ cấu ngành, công nghệ, lương cứng nhắc).'],
                    ['id' => 'm7_fc4', 'front' => 'Đường cong Phillips trong ngắn hạn và dài hạn khác nhau thế nào?', 'back' => 'Ngắn hạn: dốc xuống (đánh đổi giữa lạm phát và thất nghiệp). Dài hạn: thẳng đứng tại tỷ lệ thất nghiệp tự nhiên $u_n$.'],
                ],
            ],
        ],
        [
            'id' => 'pub_i07_final', 'mod' => 'pub_m07', 'type' => 'PRACTICE_QUIZ', 'min' => 20, 'sort' => 2,
            'title' => 'Đề Ôn tập Tổng hợp Cuối kỳ (10 câu bao phủ 7 Chương • 60%)',
            'summary' => 'Bài luyện tổng hợp chuẩn cấu trúc thi kết thúc học phần Kinh tế Vĩ mô 000841.',
            'content' => '',
            'config' => [
                'passPercent' => 60,
                'shuffleQuestions' => true,
                'questions' => [
                    [
                        'id' => 'mf_1', 'type' => 'SINGLE_CHOICE',
                        'content' => '[C2] Một quốc gia có $GDP = 400$ tỷ USD và thu nhập yếu tố ròng từ nước ngoài $NIA = -25$ tỷ USD. $GNP$ của quốc gia này là:',
                        'options' => [
                            ['id' => 'a', 'text' => '375 tỷ USD'],
                            ['id' => 'b', 'text' => '425 tỷ USD'],
                            ['id' => 'c', 'text' => '400 tỷ USD'],
                            ['id' => 'd', 'text' => '350 tỷ USD'],
                        ],
                        'correctOptionIds' => ['a'],
                        'explanation' => '$GNP = GDP + NIA = 400 + (-25) = 375$ tỷ USD.',
                    ],
                    [
                        'id' => 'mf_2', 'type' => 'SINGLE_CHOICE',
                        'content' => '[C3] Cho $C_m = 0{,}8$, thuế suất $t = 0{,}25$, khuynh hướng nhập khẩu biên $M_m = 0{,}2$. Số nhân chi tiêu $k$ trong nền kinh tế mở bằng:',
                        'options' => [
                            ['id' => 'a', 'text' => '1,67'],
                            ['id' => 'b', 'text' => '2,5'],
                            ['id' => 'c', 'text' => '5,0'],
                            ['id' => 'd', 'text' => '4,0'],
                        ],
                        'correctOptionIds' => ['a'],
                        'explanation' => '$k = \\frac{1}{1 - 0{,}8(1 - 0{,}25) + 0{,}2} = \\frac{1}{1 - 0{,}6 + 0{,}2} = \\frac{1}{0{,}6} \\approx 1{,}67$.',
                    ],
                    [
                        'id' => 'mf_3', 'type' => 'SINGLE_CHOICE',
                        'content' => '[C4] Khi Ngân hàng Trung ương tăng tỷ lệ dự trữ bắt buộc, điều gì xảy ra?',
                        'options' => [
                            ['id' => 'a', 'text' => 'Số nhân tiền tăng và cung tiền tăng'],
                            ['id' => 'b', 'text' => 'Số nhân tiền giảm, cung tiền giảm và lãi suất tăng'],
                            ['id' => 'c', 'text' => 'Lãi suất giảm và đầu tư tăng'],
                            ['id' => 'd', 'text' => 'Không ảnh hưởng đến thị trường tiền tệ'],
                        ],
                        'correctOptionIds' => ['b'],
                        'explanation' => 'Tăng $r_b$ làm giảm $k_M$, thu hẹp cung tiền $M_s$ và đẩy lãi suất thị trường lên cao.',
                    ],
                    [
                        'id' => 'mf_4', 'type' => 'SINGLE_CHOICE',
                        'content' => '[C5] Tỷ giá danh nghĩa $e = 25.000$ VND/USD, mức giá ở Mỹ $P^* = 100$, mức giá ở Việt Nam $P = 125$. Tỷ giá thực $e_r$ là:',
                        'options' => [
                            ['id' => 'a', 'text' => '20.000'],
                            ['id' => 'b', 'text' => '25.000'],
                            ['id' => 'c', 'text' => '31.250'],
                            ['id' => 'd', 'text' => '18.750'],
                        ],
                        'correctOptionIds' => ['a'],
                        'explanation' => '$e_r = e \\cdot \\frac{P^*}{P} = 25.000 \\times \\frac{100}{125} = 20.000$.',
                    ],
                    [
                        'id' => 'mf_5', 'type' => 'SINGLE_CHOICE',
                        'content' => '[C6] Chính sách tài khóa mở rộng (tăng $G$, giảm $T$) làm đường nào dịch chuyển?',
                        'options' => [
                            ['id' => 'a', 'text' => 'AD dịch chuyển sang phải'],
                            ['id' => 'b', 'text' => 'AD dịch chuyển sang trái'],
                            ['id' => 'c', 'text' => 'SAS dịch chuyển sang trái'],
                            ['id' => 'd', 'text' => 'LAS dịch chuyển sang trái'],
                        ],
                        'correctOptionIds' => ['a'],
                        'explanation' => 'Tăng $G$ hoặc giảm $T$ làm tăng tổng cầu $AD$, đẩy đường $AD$ sang phải.',
                    ],
                    [
                        'id' => 'mf_6', 'type' => 'SINGLE_CHOICE',
                        'content' => '[C7] Nếu lãi suất danh nghĩa gửi tiết kiệm là $7\\%$/năm và tỷ lệ lạm phát là $4\\%$/năm, lãi suất thực người gửi nhận được là:',
                        'options' => [
                            ['id' => 'a', 'text' => '11%/năm'],
                            ['id' => 'b', 'text' => '3%/năm'],
                            ['id' => 'c', 'text' => '-3%/năm'],
                            ['id' => 'd', 'text' => '28%/năm'],
                        ],
                        'correctOptionIds' => ['b'],
                        'explanation' => 'Theo phương trình Fisher: $r = i - \\pi = 7\\% - 4\\% = 3\\%$/năm.',
                    ],
                    [
                        'id' => 'mf_7', 'type' => 'SINGLE_CHOICE',
                        'content' => '[C7] Công nhân ngành dệt may mất việc do doanh nghiệp tự động hóa dây chuyền và chưa kịp đào tạo kỹ năng số mới thuộc loại thất nghiệp nào?',
                        'options' => [
                            ['id' => 'a', 'text' => 'Thất nghiệp cơ cấu'],
                            ['id' => 'b', 'text' => 'Thất nghiệp cọ xát'],
                            ['id' => 'c', 'text' => 'Thất nghiệp thời vụ'],
                            ['id' => 'd', 'text' => 'Ngoài lực lượng lao động'],
                        ],
                        'correctOptionIds' => ['a'],
                        'explanation' => 'Sự không khớp về kỹ năng do chuyển dịch cơ cấu/công nghệ tạo ra thất nghiệp cơ cấu.',
                    ],
                    [
                        'id' => 'mf_8', 'type' => 'SINGLE_CHOICE',
                        'content' => '[C7] Chỉ số giá tiêu dùng $CPI$ năm trước là $120$, năm nay là $126$. Tỷ lệ lạm phát năm nay là:',
                        'options' => [
                            ['id' => 'a', 'text' => '4,76%'],
                            ['id' => 'b', 'text' => '5%'],
                            ['id' => 'c', 'text' => '6%'],
                            ['id' => 'd', 'text' => '26%'],
                        ],
                        'correctOptionIds' => ['b'],
                        'explanation' => '$\\pi = \\frac{126 - 120}{120} \\times 100\\% = 5\\%$.',
                    ],
                    [
                        'id' => 'mf_9', 'type' => 'SINGLE_CHOICE',
                        'content' => '[C7] Khi lạm phát bất ngờ tăng cao hơn dự kiến, nhóm đối tượng nào sau đây được HƯỞNG LỢI?',
                        'options' => [
                            ['id' => 'a', 'text' => 'Người đi vay với lãi suất danh nghĩa cố định'],
                            ['id' => 'b', 'text' => 'Người cho vay với lãi suất danh nghĩa cố định'],
                            ['id' => 'c', 'text' => 'Người hưởng lương hưu cố định'],
                            ['id' => 'd', 'text' => 'Người giữ nhiều tiền mặt'],
                        ],
                        'correctOptionIds' => ['a'],
                        'explanation' => 'Lạm phát cao làm giảm giá trị thực của khoản nợ phải trả, nên người đi vay lãi suất cố định được lợi.',
                    ],
                    [
                        'id' => 'mf_10', 'type' => 'SINGLE_CHOICE',
                        'content' => '[C7] Trong dài hạn, đường cong Phillips có hình dạng:',
                        'options' => [
                            ['id' => 'a', 'text' => 'Dốc xuống'],
                            ['id' => 'b', 'text' => 'Dốc lên'],
                            ['id' => 'c', 'text' => 'Thẳng đứng tại tỷ lệ thất nghiệp tự nhiên $u_n$'],
                            ['id' => 'd', 'text' => 'Nằm ngang tại lạm phát 0%'],
                        ],
                        'correctOptionIds' => ['c'],
                        'explanation' => 'Trong dài hạn, thất nghiệp luôn quay về mức tự nhiên $u_n$ bất kể tỷ lệ lạm phát.',
                    ],
                ],
            ],
        ],
    ]);

    $iStmt = $pdo->prepare(
        'INSERT INTO lms_items (id, class_id, module_id, item_type, title, summary, content_text, file_url, file_name, file_size, file_mime, external_url, config_json, estimated_minutes, sort_order, is_published, created_at, updated_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, \'\', \'\', 0, \'\', ?, ?, ?, ?, 1, ?, ?)'
    );
    foreach ($items as $it) {
        $iStmt->execute([
            $it['id'],
            $classId,
            $it['mod'],
            $it['type'],
            $it['title'],
            $it['summary'],
            $it['content'],
            (string) ($it['externalUrl'] ?? ''),
            json_encode($it['config'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            $it['min'],
            $it['sort'],
            $now,
            $now,
        ]);
    }

    $pdo->prepare(
        'INSERT INTO lms_announcements (id, class_id, author_name, title, content, is_pinned, created_at)
         VALUES (?, ?, ?, ?, ?, 1, ?)'
    )->execute([
        'pub_ann_macro_1',
        $classId,
        'Khoa Quản trị Kinh doanh — VNEconomics',
        'Chào mừng đến với Khóa học Mở Miễn phí: Kinh tế Vĩ mô (000841)',
        "Khóa học được biên soạn sát Đề cương học phần 000841 (3 Tín chỉ • 7 Chương • Ngành Kinh tế số).\n• Lộ trình học: Đọc bài giảng KaTeX → Lật Flashcards → Làm Quiz chấm ngay từng chương → Nộp 2 Bài tập vận dụng theo Rubric 6 tiêu chí → Luyện Đề Tổng hợp Cuối kỳ.\n• Điều kiện cấp Chứng nhận hoàn thành (PDF + QR): Hoàn thành tối thiểu 80% hoạt động và đạt điểm tổng kết ≥ 4.0/10.",
        $now,
    ]);
}
