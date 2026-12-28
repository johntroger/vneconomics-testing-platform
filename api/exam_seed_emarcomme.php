<?php
declare(strict_types=1);

/**
 * Idempotent Question Bank Seeder for Super Admin (MASTER_ADMIN):
 * Course: "E-Marketing & Thương mại điện tử" (EMARCOM — K23 - DLG)
 * 500 single-choice questions across 4 chapters:
 *   - Buổi 1: Tổng quan về E-Marketing (100 câu — 20%)
 *   - Buổi 3: Tổng quan về E-Commerce (150 câu — 30%)
 *   - Buổi 4 & 5: Các công cụ E-Marcomme (200 câu — 40%)
 *   - Buổi 8: Kế hoạch E-Marcomme (50 câu — 10%)
 */

function ensureEmarcommeQuestionBank(PDO $pdo): void
{
    static $checked = false;
    if ($checked) {
        return;
    }
    $checked = true;

    $courseId = 'course_emarcomme_dlg23';

    try {
        $chkCourse = $pdo->prepare('SELECT 1 FROM courses WHERE id = ? LIMIT 1');
        $chkCourse->execute([$courseId]);
        $hasCourse = (bool) $chkCourse->fetchColumn();

        if ($hasCourse) {
            $chkCount = $pdo->prepare('SELECT COUNT(*) FROM questions WHERE course_id = ?');
            $chkCount->execute([$courseId]);
            if ((int) $chkCount->fetchColumn() >= 500) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'EMARCOM_BANK_JSON'
{
  "course": {
    "id": "course_emarcomme_dlg23",
    "code": "EMARCOM",
    "name": "E-Marketing & Thương mại điện tử",
    "semester": "K23 - DLG",
    "credits": 3,
    "ownerId": "MASTER_ADMIN"
  },
  "questions": [
    {
      "id": "q_emarc_b1_001",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Theo nội dung bài giảng Buổi 1, E-Marketing được định nghĩa chính xác nhất là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Quá trình thiết kế website và gửi email giới thiệu sản phẩm cho khách hàng doanh nghiệp"
        },
        {
          "id": "opt2",
          "text": "Toàn bộ các hoạt động Marketing được thực hiện trên các thiết bị điện tử (có kết nối Internet hoặc không) để kết nối khách hàng và quảng bá sản phẩm/dịch vụ/thương hiệu"
        },
        {
          "id": "opt3",
          "text": "Chỉ bao gồm các hoạt động chạy quảng cáo trả phí trên mạng xã hội Facebook và TikTok"
        },
        {
          "id": "opt4",
          "text": "Hoạt động mua bán hàng hóa vật lý thông qua các cửa hàng bán lẻ truyền thống"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "E-Marketing là toàn bộ các hoạt động Marketing thực hiện trên thiết bị điện tử (có hoặc không có Internet) như điện thoại, máy tính và phương tiện kỹ thuật số khác để kết nối khách hàng và quảng bá thương hiệu.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_002",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Phát biểu nào sau đây đúng khi phân biệt giữa E-Marketing và Online Marketing (Internet Marketing)?",
      "options": [
        {
          "id": "opt1",
          "text": "Online Marketing có phạm vi rộng hơn E-Marketing vì bao gồm cả báo in và truyền hình"
        },
        {
          "id": "opt2",
          "text": "E-Marketing và Online Marketing là hai khái niệm hoàn toàn đồng nhất, không có sự khác biệt"
        },
        {
          "id": "opt3",
          "text": "E-Marketing có phạm vi rộng hơn vì bao gồm cả hoạt động trên thiết bị điện tử có hoặc không có kết nối Internet, còn Online Marketing chỉ diễn ra trên Internet"
        },
        {
          "id": "opt4",
          "text": "E-Marketing chỉ dùng cho doanh nghiệp B2B, còn Online Marketing chỉ dùng cho B2C"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Bài giảng nhấn mạnh E-Marketing ≠ Marketing Online: E-Marketing/Digital Marketing diễn ra trên mọi thiết bị điện tử (có hoặc không có Internet), trong khi Online/Internet Marketing chỉ là marketing trên Internet.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_003",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Trong mối quan hệ giữa các khái niệm số, khái niệm nào có phạm vi bao trùm rộng nhất, đại diện cho toàn bộ hoạt động kinh doanh được số hóa?",
      "options": [
        {
          "id": "opt1",
          "text": "Online Marketing"
        },
        {
          "id": "opt2",
          "text": "E-Commerce"
        },
        {
          "id": "opt3",
          "text": "E-Business"
        },
        {
          "id": "opt4",
          "text": "Social Media Marketing"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "E-Business là toàn bộ hoạt động kinh doanh được số hóa (quản trị nội bộ, sản xuất, logistics, tài chính, marketing, bán hàng...), bao trùm cả E-Commerce và E-Marketing.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_004",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Vùng giao giữa E-Marketing và E-Commerce (gọi là E-Marcomme trong học phần) đề cập đến nhóm hoạt động nào sau đây?",
      "options": [
        {
          "id": "opt1",
          "text": "Các hoạt động marketing trực tuyến phục vụ trực tiếp cho việc bán hàng thương mại điện tử như quảng cáo sàn, SEO sản phẩm, livestream bán hàng"
        },
        {
          "id": "opt2",
          "text": "Hoạt động sản xuất nguyên vật liệu thô tại nhà máy"
        },
        {
          "id": "opt3",
          "text": "Hoạt động phát tờ rơi và treo băng rôn tại các siêu thị truyền thống"
        },
        {
          "id": "opt4",
          "text": "Hoạt động quản trị nhân sự và kế toán nội bộ trên phần mềm ERP"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Vùng giao giữa E-Marketing và E-Commerce là các hoạt động marketing trực tuyến phục vụ trực tiếp cho bán hàng TMĐT như quảng cáo sàn, SEO sản phẩm, livestream bán hàng.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_005",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Vì sao trong góc nhìn của người học Logistics, lời hứa giao hàng ('Giao 2h', 'Freeship', 'Đổi trả 15 ngày') lại được xem là một công cụ marketing?",
      "options": [
        {
          "id": "opt1",
          "text": "Vì lời hứa giao hàng giúp shop không cần tối ưu chất lượng hay hình ảnh sản phẩm"
        },
        {
          "id": "opt2",
          "text": "Vì các sàn TMĐT chỉ cho phép đăng bán hàng nếu shop có đội xe tải riêng"
        },
        {
          "id": "opt3",
          "text": "Vì khách hàng trực tuyến ra quyết định mua chịu ảnh hưởng rất lớn từ tốc độ, chi phí và sự tiện lợi của dịch vụ vận hành"
        },
        {
          "id": "opt4",
          "text": "Vì đơn vị vận chuyển sẽ tự chi trả toàn bộ ngân sách chạy quảng cáo cho shop"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Trên môi trường online, dịch vụ vận hành như giao nhanh, freeship, đổi trả dễ trực tiếp thuyết phục khách hàng ra quyết định mua hàng.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_006",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Trong mối liên kết giữa E-Marcomme và Logistics, vì sao mỗi chiến dịch Flash Sale, 11.11 hay livestream lớn được xem là 'một cú sốc nhu cầu'?",
      "options": [
        {
          "id": "opt1",
          "text": "Vì nhu cầu thị trường luôn giảm về 0 ngay sau khi kết thúc chiến dịch"
        },
        {
          "id": "opt2",
          "text": "Vì khách hàng chỉ xem livestream mà không bao giờ đặt đơn hàng"
        },
        {
          "id": "opt3",
          "text": "Vì lượng đơn hàng tăng đột biến trong thời gian ngắn gây áp lực lớn lên tồn kho, đóng gói và vận chuyển"
        },
        {
          "id": "opt4",
          "text": "Vì sàn TMĐT sẽ tạm ngừng hoạt động kho vận trong các ngày siêu sale"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Flash sale, ngày đôi 11.11, livestream tạo ra đột biến đơn hàng, đòi hỏi khâu kho bãi, đóng gói và vận chuyển phải dự báo và sẵn sàng năng lực xử lý.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_007",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Theo quan điểm tích hợp E-Marketing và Logistics trong bài học, phễu marketing của một shop TMĐT chỉ thực sự kết thúc khi nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Ngay khi khách hàng nhìn thấy mẫu quảng cáo trên mạng xã hội"
        },
        {
          "id": "opt2",
          "text": "Ngay khi khách hàng bấm nút 'Đặt hàng' trên ứng dụng"
        },
        {
          "id": "opt3",
          "text": "Khi hàng hóa được giao thành công đến tay khách hàng và không bị hủy/hoàn"
        },
        {
          "id": "opt4",
          "text": "Ngay khi shop in xong phiếu gửi hàng tại kho"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Phễu marketing chỉ kết thúc khi hàng giao thành công; đơn hủy, giao trễ hay hoàn hàng đều làm mất doanh thu thật và giảm điểm uy tín của shop.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_008",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Yếu tố nào sau đây KHÔNG nằm trong 5 bối cảnh thúc đẩy sự phát triển của E-Marketing được trình bày trong Buổi 1?",
      "options": [
        {
          "id": "opt1",
          "text": "Hàng hóa dịch vụ được số hóa và đa dạng hóa nhờ công nghệ"
        },
        {
          "id": "opt2",
          "text": "Hành vi khách hàng thay đổi"
        },
        {
          "id": "opt3",
          "text": "Hạ tầng logistics TMĐT phát triển (giao nhanh, COD, kho fulfillment)"
        },
        {
          "id": "opt4",
          "text": "Sự suy giảm hoàn toàn của hạ tầng viễn thông di động toàn cầu"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "5 bối cảnh phát triển của E-Marketing gồm: hành vi KH thay đổi, loại bỏ trở ngại trung gian, hàng hóa dịch vụ số hóa, đa dạng hóa sản phẩm nhờ công nghệ, và hạ tầng logistics TMĐT phát triển.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_009",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Dưới góc nhìn Logistics, khi mô hình bán trực tiếp tới người tiêu dùng (D2C) phát triển mạnh, nhận định nào sau đây là chính xác?",
      "options": [
        {
          "id": "opt1",
          "text": "D2C chỉ áp dụng cho sản phẩm phần mềm, không thể áp dụng cho hàng vật lý"
        },
        {
          "id": "opt2",
          "text": "D2C xóa bỏ mọi đơn vị vận chuyển vì nhà sản xuất tự giao từng đơn hàng trên toàn quốc"
        },
        {
          "id": "opt3",
          "text": "D2C làm tăng gấp đôi số lượng đại lý phân phối cấp 1, cấp 2 truyền thống"
        },
        {
          "id": "opt4",
          "text": "D2C không xóa bỏ hoàn toàn trung gian mà chuyển vai trò trung gian sang sàn TMĐT, kho fulfillment (3PL) và đơn vị giao hàng chặng cuối"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Trong D2C, trung gian truyền thống giảm bớt nhưng vai trò trung gian chuyển dịch sang nền tảng số (sàn TMĐT), kho fulfillment 3PL và đơn vị giao hàng chặng cuối.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_010",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "ANALYZE",
      "cloCode": "CLO1",
      "content": "Sự khác biệt cốt lõi về chi phí giao hàng giữa hàng hóa số hóa (phần mềm, e-book, phim ảnh) và hàng hóa vật lý trong TMĐT là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Hàng số luôn có chi phí vận chuyển chặng cuối cao hơn hàng vật lý"
        },
        {
          "id": "opt2",
          "text": "Hàng vật lý có chi phí lưu kho và đóng gói bằng 0 nếu bán trên sàn TMĐT"
        },
        {
          "id": "opt3",
          "text": "Không có sự khác biệt nào về chi phí giao nhận giữa hàng số và hàng vật lý"
        },
        {
          "id": "opt4",
          "text": "Hàng số không cần kho, đóng gói, vận chuyển nên chi phí giao thêm một đơn gần như bằng 0; còn hàng vật lý chịu chi phí logistics quyết định biên lợi nhuận"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Hàng số hóa phân phối qua Internet nên chi phí biên giao thêm 1 đơn gần như bằng 0; ngược lại với hàng vật lý, logistics (kho, đóng gói, ship, hoàn hàng) quyết định trực tiếp lợi nhuận.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_011",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Trong đa dạng hóa sản phẩm nhờ công nghệ, thuật ngữ MR (Mixed Reality) được hiểu là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Phương pháp nghiên cứu thị trường bằng bảng hỏi giấy"
        },
        {
          "id": "opt2",
          "text": "Tỷ lệ doanh thu tiếp thị trung bình trên mỗi khách hàng"
        },
        {
          "id": "opt3",
          "text": "Sự kết hợp giữa thực tế ảo (VR) và thực tế tăng cường (AR)"
        },
        {
          "id": "opt4",
          "text": "Hình thức bán lẻ đa kênh giữa cửa hàng tạp hóa và siêu thị"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide Buổi 1 nêu rõ MR (Mixed Reality) = VR (Virtual Reality) + AR (Augmented Reality), tiêu biểu với bước đột phá như Apple Vision Pro.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_012",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Dịch vụ COD (Cash on Delivery – thu tiền khi nhận hàng) đóng vai trò gì trong hạ tầng logistics TMĐT tại Việt Nam?",
      "options": [
        {
          "id": "opt1",
          "text": "Bắt buộc khách hàng phải chuyển khoản trước 100% trước khi shop đóng gói"
        },
        {
          "id": "opt2",
          "text": "Giúp loại bỏ hoàn toàn rủi ro khách hàng từ chối nhận hàng"
        },
        {
          "id": "opt3",
          "text": "Giúp khách hàng chưa quen thanh toán trước vẫn yên tâm mua online nhờ shipper thu hộ tiền cho shop"
        },
        {
          "id": "opt4",
          "text": "Chỉ áp dụng cho các đơn hàng dịch vụ số như phần mềm và khóa học online"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "COD giúp vượt qua rào cản niềm tin cho người mua chưa quen trả trước, khi shipper thu hộ tiền lúc giao hàng.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_013",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Kho fulfillment của sàn TMĐT hoặc đơn vị 3PL mang lại lợi ích nổi bật nào cho các shop quy mô nhỏ?",
      "options": [
        {
          "id": "opt1",
          "text": "Tự động thiết kế và sản xuất sản phẩm mới thay cho thương hiệu"
        },
        {
          "id": "opt2",
          "text": "Lưu hàng, đóng gói và giao hàng thay shop, giúp shop nhỏ vẫn có thể bán hàng toàn quốc nhanh chóng"
        },
        {
          "id": "opt3",
          "text": "Miễn phí hoàn toàn giá vốn nhập hàng cho người bán"
        },
        {
          "id": "opt4",
          "text": "Đảm bảo 100% khách hàng sẽ đánh giá 5 sao bất kể chất lượng sản phẩm"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Kho fulfillment thay shop đảm nhiệm lưu kho, đóng gói, bàn giao vận chuyển, mở rộng khả năng phục vụ toàn quốc.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_014",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Đặc điểm nào sau đây KHÔNG thuộc 7 đặc điểm nổi bật của E-Marketing được trình bày trong Buổi 1?",
      "options": [
        {
          "id": "opt1",
          "text": "Đo lường được và có thể triển khai với ngân sách thấp"
        },
        {
          "id": "opt2",
          "text": "Chỉ hoạt động trong giờ hành chính từ thứ Hai đến thứ Sáu"
        },
        {
          "id": "opt3",
          "text": "Tốc độ nhanh và thời gian hoạt động liên tục không bị gián đoạn"
        },
        {
          "id": "opt4",
          "text": "Phạm vi toàn cầu, chọn lọc đối tượng và bám đuổi khách hàng"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "7 đặc điểm của E-Marketing gồm: tốc độ nhanh, hoạt động liên tục 24/7, phạm vi toàn cầu, chọn lọc đối tượng, bám đuổi khách hàng, đo lường được và ngân sách thấp.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_015",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Case study về Zara và Shein trong Buổi 1 minh họa trực tiếp cho đặc điểm nào của E-Marketing kết hợp chuỗi cung ứng?",
      "options": [
        {
          "id": "opt1",
          "text": "Tốc độ nhanh nhờ chuỗi cung ứng phản ứng nhanh dựa trên dữ liệu bán hàng và xu hướng online"
        },
        {
          "id": "opt2",
          "text": "Chỉ dựa vào quảng cáo truyền hình để xây dựng nhận diện"
        },
        {
          "id": "opt3",
          "text": "Từ bỏ hoàn toàn bán hàng trực tuyến để quay về chợ truyền thống"
        },
        {
          "id": "opt4",
          "text": "Chiến lược chỉ sản xuất hàng loạt số lượng cực lớn trước mùa bán 12 tháng"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Zara rút ngắn thời gian từ thiết kế đến cửa hàng còn 1–2 tuần, còn Shein thử nghiệm lô nhỏ theo dữ liệu online, mẫu nào bán chạy mới sản xuất thêm.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_016",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Trong ví dụ về phạm vi toàn cầu và lợi thế logistics TMĐT, mạng lưới logistics xuyên biên giới của tập đoàn Alibaba có tên là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "GrabExpress"
        },
        {
          "id": "opt2",
          "text": "Amazon Prime"
        },
        {
          "id": "opt3",
          "text": "SPX Instant"
        },
        {
          "id": "opt4",
          "text": "Cainiao"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Alibaba xây dựng mạng lưới logistics Cainiao phục vụ TMĐT xuyên biên giới, còn Amazon nổi tiếng với chương trình giao nhanh miễn phí Amazon Prime.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_017",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Tính năng 'bám đuổi khách hàng' (retargeting/remarketing) trong E-Marketing mang lại ý nghĩa gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Hiển thị lại thông điệp quảng cáo tới những người đã từng xem sản phẩm, ghé thăm website hoặc bỏ giỏ hàng để thúc đẩy chuyển đổi"
        },
        {
          "id": "opt2",
          "text": "Gửi hàng miễn phí không cần khách đặt mua"
        },
        {
          "id": "opt3",
          "text": "Gọi điện liên tục nhiều lần trong ngày cho người chưa từng biết đến thương hiệu"
        },
        {
          "id": "opt4",
          "text": "Khóa tài khoản của khách hàng nếu họ thoát trang mà chưa mua"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Bám đuổi khách hàng giúp tiếp cận lại đúng nhóm khách đã thể hiện sự quan tâm (xem trang, thêm giỏ hàng) nhằm tăng tỷ lệ chốt đơn.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_018",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Vị trí công việc nào sau đây thuộc nhóm nghề nghiệp TMĐT & Logistics được liệt kê trong bài giảng Buổi 1?",
      "options": [
        {
          "id": "opt1",
          "text": "Last-mile / Delivery Planner và Customer Service & Returns (Reverse logistics)"
        },
        {
          "id": "opt2",
          "text": "Kỹ sư thiết kế cầu đường dân dụng"
        },
        {
          "id": "opt3",
          "text": "Biên tập viên báo in địa phương"
        },
        {
          "id": "opt4",
          "text": "Kiểm toán viên thuế thu nhập cá nhân"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Nhóm nghề nghiệp TMĐT & Logistics gồm: E-commerce Operations/Marketplace Executive, Fulfillment/Warehouse Supervisor, Last-mile/Delivery Planner, Demand & Inventory Planner, Customer Service & Returns (Reverse logistics).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_019",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Lợi ích chính của E-Marketing đối với doanh nghiệp bao gồm những nội dung nào sau đây?",
      "options": [
        {
          "id": "opt1",
          "text": "Không cần tuân thủ quy định pháp luật về quảng cáo và thuế"
        },
        {
          "id": "opt2",
          "text": "Loại bỏ hoàn toàn đối thủ cạnh tranh trên thị trường"
        },
        {
          "id": "opt3",
          "text": "Tăng chi phí thuê mặt bằng cố định ở các trung tâm thương mại"
        },
        {
          "id": "opt4",
          "text": "Thông tin thị trường nhanh chóng, giảm chi phí hoạt động và phát triển sản phẩm phù hợp với từng khách hàng"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide Buổi 1 chỉ ra 3 lợi ích lớn cho doanh nghiệp: nắm thông tin thị trường nhanh chóng, giảm chi phí hoạt động và phát triển sản phẩm phù hợp từng nhóm khách hàng.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_020",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Đối với khách hàng cá nhân, E-Marketing mang lại 3 lợi ích chủ yếu nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Ít lựa chọn sản phẩm hơn nhưng không cần so sánh giá"
        },
        {
          "id": "opt2",
          "text": "Nhiều thông tin hơn, mua sắm thuận tiện dễ dàng và chi phí mua thấp hơn"
        },
        {
          "id": "opt3",
          "text": "Phải đi xa hơn để mua hàng nhưng giá bán luôn cao hơn"
        },
        {
          "id": "opt4",
          "text": "Được trực tiếp chạm và dùng thử mọi sản phẩm trước khi đặt hàng"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Khách hàng cá nhân có nhiều thông tin hơn để so sánh, mua sắm thuận tiện mọi lúc mọi nơi và thường tiếp cận mức giá/chi phí mua thấp hơn.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_021",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Đối với xã hội, sự phát triển của E-Marketing và TMĐT tạo ra tác động tích cực nào sau đây?",
      "options": [
        {
          "id": "opt1",
          "text": "Làm biến mất hoàn toàn nhu cầu vận chuyển hàng hóa trong nền kinh tế"
        },
        {
          "id": "opt2",
          "text": "Thu hẹp quy mô kinh doanh của các doanh nghiệp vừa và nhỏ"
        },
        {
          "id": "opt3",
          "text": "Hình thành nhiều loại hình doanh nghiệp và việc làm mới (shipper, kho fulfillment, dịch vụ giao nhận), góp phần tăng trưởng kinh tế"
        },
        {
          "id": "opt4",
          "text": "Giảm số lượng ngành nghề dịch vụ hỗ trợ logistics"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "E-Marketing và TMĐT tạo thêm nhiều mô hình kinh doanh, nguồn thu mới, dễ mở rộng quy mô doanh nghiệp và tạo nhiều việc làm mới trong chuỗi giao nhận – fulfillment.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_022",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Trong mô hình Integrated Digital Marketing, thuật ngữ SEM (Search Engine Marketing) bao gồm hai thành phần chính nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Email Marketing và SMS Marketing"
        },
        {
          "id": "opt2",
          "text": "Livestream và phát tờ rơi truyền thống"
        },
        {
          "id": "opt3",
          "text": "Kho fulfillment và dịch vụ COD"
        },
        {
          "id": "opt4",
          "text": "SEO (tối ưu hóa công cụ tìm kiếm) và PPC (quảng cáo trả phí theo lượt nhấp)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 49 Buổi 1 nêu rõ SEM = SEO + PPC trong bức tranh Integrated Digital Marketing dựa trên dữ liệu (Data-Driven).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_023",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Nhóm công cụ chính của kênh sàn TMĐT (như Shopee, TikTok Shop) được giới thiệu ở Buổi 1 gồm những gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ có duy nhất một công cụ là giảm giá sản phẩm"
        },
        {
          "id": "opt2",
          "text": "Quảng cáo trong sàn, khuyến mãi/voucher, livestream & video, tiếp thị liên kết (KOC)"
        },
        {
          "id": "opt3",
          "text": "Hội chợ triển lãm trực tiếp và gọi điện thoại bàn ngẫu nhiên"
        },
        {
          "id": "opt4",
          "text": "Quảng cáo truyền hình giờ vàng, biển tấm lớn ngoài trời, báo giấy"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "4 nhóm công cụ chính trên kênh sàn TMĐT là: quảng cáo trong sàn, khuyến mãi/voucher, livestream & video, và tiếp thị liên kết (KOC).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_024",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Sự khác biệt cốt lõi về mục tiêu giữa Performance Marketing và Branding là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Performance Marketing luôn miễn phí, còn Branding luôn phải trả tiền theo từng lượt click"
        },
        {
          "id": "opt2",
          "text": "Performance Marketing hướng tới nhận được các hành động/chuyển đổi cụ thể, còn Branding hướng tới xây dựng vốn thương hiệu (brand equity)"
        },
        {
          "id": "opt3",
          "text": "Branding chỉ chạy trên sàn TMĐT, còn Performance Marketing chỉ chạy trên truyền hình"
        },
        {
          "id": "opt4",
          "text": "Performance Marketing không cần đo lường, còn Branding chỉ đo bằng số đơn hàng chốt ngay"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Performance Marketing tập trung vào hành động cụ thể (đo bằng conversion), trong khi Branding tập trung xây dựng tài sản thương hiệu dài hạn (đo bằng reach, nhận thức, cảm nhận).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_025",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Để tìm hiểu khách hàng hành động và cảm nhận như thế nào, Performance Marketing và Branding sử dụng phương pháp nghiên cứu khác nhau ra sao?",
      "options": [
        {
          "id": "opt1",
          "text": "Cả hai đều không sử dụng bất kỳ công cụ đo lường hay khảo sát nào"
        },
        {
          "id": "opt2",
          "text": "Branding dùng pixel theo dõi lượt nhấp; Performance Marketing dùng thảo luận nhóm tập trung"
        },
        {
          "id": "opt3",
          "text": "Performance Marketing dùng theo dõi và thử nghiệm để xem khách hàng làm gì; Branding dùng khảo sát và phỏng vấn để hiểu khách hàng nghĩ và cảm nhận gì"
        },
        {
          "id": "opt4",
          "text": "Performance Marketing chỉ dùng phỏng vấn sâu; Branding chỉ dùng A/B testing nút bấm"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Performance Marketing sử dụng tracking và thử nghiệm để đo hành vi thực tế; Branding sử dụng khảo sát, phỏng vấn để đo lường suy nghĩ và cảm nhận của công chúng.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_026",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Theo câu hỏi Quiz trong bài giảng Buổi 1, nguyên nhân chính khiến Performance Marketing trở nên phổ biến hơn Branding trong thời kỳ kỹ thuật số là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Vì pháp luật cấm doanh nghiệp làm hoạt động Branding"
        },
        {
          "id": "opt2",
          "text": "Vì Performance Marketing luôn rẻ hơn Branding trong mọi trường hợp"
        },
        {
          "id": "opt3",
          "text": "Sự thay đổi của công nghệ (cho phép theo dõi, nhắm mục tiêu và đo lường chuyển đổi chi tiết)"
        },
        {
          "id": "opt4",
          "text": "Vì Performance Marketing hoàn toàn thay thế được vai trò của Branding"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Sự phát triển công nghệ số (tracking, nền tảng quảng cáo số, đo lường thời gian thực) là động lực khiến Performance Marketing bùng nổ.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_027",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Nhận định: 'Sự phát triển mạnh mẽ của Performance Marketing khiến cho Branding trở nên ít quan trọng hơn.' Nhận định này Đúng hay Sai theo nội dung Buổi 1?",
      "options": [
        {
          "id": "opt1",
          "text": "Đúng, vì Branding không còn tác dụng gì với các shop trên sàn TMĐT"
        },
        {
          "id": "opt2",
          "text": "Sai, vì một thương hiệu đáng tin cậy giúp Performance Marketing đạt tỷ lệ chuyển đổi cao hơn và chi phí mỗi đơn (CPO) thấp hơn"
        },
        {
          "id": "opt3",
          "text": "Đúng, vì khách hàng mua online chỉ quan tâm quảng cáo hiện ra mà không quan tâm uy tín shop"
        },
        {
          "id": "opt4",
          "text": "Đúng, vì chi phí Performance Marketing luôn giảm dần về 0 theo thời gian"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Nhận định này SAI. Slide 57-58 nhấn mạnh một thương hiệu đáng tin cậy (ví dụ shop 4,9★ giao đúng hẹn) giúp cùng một mẫu quảng cáo có CR cao hơn và CPO thấp hơn nhiều so với shop mới.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_028",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "ANALYZE",
      "cloCode": "CLO1",
      "content": "Hạn chế nào sau đây là rủi ro lớn nhất khi doanh nghiệp chỉ tập trung quá mức vào Performance Marketing ngắn hạn?",
      "options": [
        {
          "id": "opt1",
          "text": "Không thể chạy quảng cáo trên các nền tảng như Google hay Facebook"
        },
        {
          "id": "opt2",
          "text": "Không thể theo dõi được số lượt click và số đơn hàng phát sinh"
        },
        {
          "id": "opt3",
          "text": "Tự động làm tăng điểm uy tín thương hiệu mà không cần chăm sóc khách hàng"
        },
        {
          "id": "opt4",
          "text": "Đánh mất tài sản dài hạn như brand equity, lòng trung thành khách hàng và lợi thế cạnh tranh, đồng thời chi phí quảng cáo ngày càng cao"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Ba vấn đề của Performance Marketing là: đánh mất tài sản dài hạn (brand equity, loyalty), chi phí ngày càng tăng/hiệu quả giảm dần, và rủi ro vi phạm quy định (quảng cáo thổi phồng sai sự thật).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_029",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO1",
      "content": "Hai shop cùng bán một sản phẩm với cùng mẫu quảng cáo và giá thầu: Shop A đạt 4,9★ và giao hàng đúng hẹn; Shop B mới lập chưa có đánh giá. Kết quả nào thường xảy ra nhất?",
      "options": [
        {
          "id": "opt1",
          "text": "Cả hai shop luôn có CR và CPO hoàn toàn bằng nhau vì chạy cùng mẫu quảng cáo"
        },
        {
          "id": "opt2",
          "text": "Shop A sẽ bị sàn tắt quảng cáo vì đã có nhiều đánh giá tốt"
        },
        {
          "id": "opt3",
          "text": "Shop A có tỷ lệ chuyển đổi (CR) cao hơn và chi phí trên mỗi đơn hàng (CPO) thấp hơn Shop B"
        },
        {
          "id": "opt4",
          "text": "Shop B chắc chắn có CPO thấp hơn nhờ chưa có đánh giá"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Uy tín thương hiệu/gian hàng (Branding) bổ trợ trực tiếp cho hiệu quả Performance Marketing: tăng tỷ lệ chuyển đổi và hạ thấp CPO.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_030",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Trong mô hình POE (Paid – Owned – Earned Media), Paid Media được định nghĩa là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Nhóm kênh truyền thông mà doanh nghiệp phải trả phí để triển khai quảng bá sản phẩm/dịch vụ đến khách hàng"
        },
        {
          "id": "opt2",
          "text": "Hệ thống phần mềm quản lý tồn kho nội bộ của doanh nghiệp"
        },
        {
          "id": "opt3",
          "text": "Nhóm kênh thuộc quyền sở hữu hoàn toàn của doanh nghiệp như website và ứng dụng di động"
        },
        {
          "id": "opt4",
          "text": "Nhóm kênh mà khách hàng hoặc báo chí tự nguyện nhắc đến và đánh giá về doanh nghiệp"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Paid Media là bất kỳ kênh truyền thông nào doanh nghiệp phải tốn chi phí để triển khai (Facebook Ads, Google Ads, TikTok Ads...).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_031",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Trong mô hình POE, nhóm ví dụ nào sau đây thuộc hoàn toàn về Owned Media?",
      "options": [
        {
          "id": "opt1",
          "text": "Quảng cáo tài trợ trên YouTube và thuê KOL đăng bài trả phí"
        },
        {
          "id": "opt2",
          "text": "Website doanh nghiệp, Mobile App của hãng, Facebook Fanpage chính thức"
        },
        {
          "id": "opt3",
          "text": "Bài review tự nhiên của khách hàng, đánh giá 5 sao trên sàn, bài báo chí tự viết"
        },
        {
          "id": "opt4",
          "text": "Google Ads, TikTok Ads, banner trả phí trên báo điện tử"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Owned Media là các tài sản thuộc quyền sở hữu và kiểm soát của doanh nghiệp: Website, Mobile App, Fanpage, Blog, Zalo OA...",
      "points": 1
    },
    {
      "id": "q_emarc_b1_032",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Trong mô hình POE, đánh giá (reviews, ratings) tự nhiên của khách hàng, thảo luận trong cộng đồng Facebook hay bài báo chí tự đưa tin thuộc nhóm kênh nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Owned Media"
        },
        {
          "id": "opt2",
          "text": "Outbound Telemarketing"
        },
        {
          "id": "opt3",
          "text": "Paid Media"
        },
        {
          "id": "opt4",
          "text": "Earned Media"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Earned Media là nhóm kênh 'được nhắc đến' — nội dung nói về doanh nghiệp/nhãn hàng nhưng không thuộc quyền sở hữu của doanh nghiệp và không phải trả phí trực tiếp.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_033",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Điểm yếu đặc trưng nhất của Paid Media trong mô hình POE là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Không thể đo lường được lượt hiển thị hay lượt nhấp"
        },
        {
          "id": "opt2",
          "text": "Phạm vi tiếp cận luôn quá nhỏ và không thể chọn lọc đối tượng"
        },
        {
          "id": "opt3",
          "text": "Khó kiểm soát nội dung thông điệp mà chính doanh nghiệp đăng tải"
        },
        {
          "id": "opt4",
          "text": "Mang tính ngắn hạn, phụ thuộc vào ngân sách (hết tiền là hết tiếp cận) và dễ bị đối thủ cạnh tranh đè giá thầu"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Paid Media có ưu điểm tiếp cận nhanh, rộng, dễ đo lường nhưng nhược điểm là ngắn hạn, phụ thuộc vào tiền và dễ bị đối thủ đè.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_034",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Điểm mạnh và điểm yếu cốt lõi của Owned Media là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Mạnh ở độ tin cậy tuyệt đối như báo chí; yếu ở việc doanh nghiệp không thể chỉnh sửa nội dung"
        },
        {
          "id": "opt2",
          "text": "Mạnh ở việc không cần sáng tạo nội dung; yếu ở việc không gắn được với bán hàng"
        },
        {
          "id": "opt3",
          "text": "Mạnh ở tính dài hạn, bền vững, chuyển đổi chất lượng; yếu ở việc tốn nhiều công sức, thời gian xây dựng và phụ thuộc nền tảng (với social)"
        },
        {
          "id": "opt4",
          "text": "Mạnh ở việc có ngay hàng triệu người xem miễn phí sau 1 giờ; yếu ở việc phải trả tiền cho từng lượt xem"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Owned Media bền vững, dài hạn, tạo chuyển đổi chất lượng và ít tốn chi phí quảng cáo trực tiếp, nhưng cần nhiều thời gian, công sức sáng tạo và phạm vi tiếp cận ban đầu nhỏ.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_035",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Rủi ro lớn nhất của Earned Media mà doanh nghiệp phải đối mặt là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Khó kiểm soát nội dung, dễ bị đối thủ chơi xấu hoặc phát sinh khủng hoảng truyền thông"
        },
        {
          "id": "opt2",
          "text": "Phải trả phí đấu thầu quảng cáo hàng ngày rất tốn kém"
        },
        {
          "id": "opt3",
          "text": "Không có khả năng lan truyền (viral) trên mạng xã hội"
        },
        {
          "id": "opt4",
          "text": "Khách hàng hoàn toàn không tin tưởng vào đánh giá từ cộng đồng"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Earned Media có độ tin cậy cao và sức lan truyền mạnh (như case Điện Máy Xanh, Mì Thanh Long), nhưng điểm yếu là khó kiểm soát và dễ gặp khủng hoảng truyền thông.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_036",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Trong phễu E-Marketing (TOFU – MOFU – BOFU), ba tầng Nhận diện – Cân nhắc – Chuyển đổi tương ứng với các nhóm chỉ số nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Cả 3 tầng đều chỉ dùng duy nhất một chỉ số là số lượt hiển thị (Impression)"
        },
        {
          "id": "opt2",
          "text": "Upper funnel: Message/Lead; Middle funnel: Revenue; Lower funnel: Frequency"
        },
        {
          "id": "opt3",
          "text": "Upper funnel: Order/Revenue; Middle funnel: Impression; Lower funnel: Reach"
        },
        {
          "id": "opt4",
          "text": "Upper funnel: Reach/Impression/View/Traffic; Middle funnel: Lead/Install/Message; Lower funnel: New customer/Order/Revenue"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 63 phân rõ: Upper funnel (Nhận diện) đo Reach, Impression, Frequency, View, Engagement, Traffic; Middle funnel (Cân nhắc) đo Lead, Install, Message; Lower funnel (Chuyển đổi) đo New customer, Order, Revenue.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_037",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Công thức tính tỷ lệ nhấp chuột CTR (Click Through Rate) trong phễu E-Marketing là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "CTR = Order / Click"
        },
        {
          "id": "opt2",
          "text": "CTR = Revenue / Cost"
        },
        {
          "id": "opt3",
          "text": "CTR = Click / Impression"
        },
        {
          "id": "opt4",
          "text": "CTR = Cost / Click"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "CTR (Click Through Rate) = Số lượt nhấp (Click) / Số lượt hiển thị (Impression), thường biểu diễn bằng phần trăm (%).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_038",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Công thức tính chỉ số CPM (Cost Per Mille – chi phí cho 1.000 lượt hiển thị) là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "CPM = (Cost / Click) × 1.000"
        },
        {
          "id": "opt2",
          "text": "CPM = (Cost / Impression) × 1.000"
        },
        {
          "id": "opt3",
          "text": "CPM = Cost / Order"
        },
        {
          "id": "opt4",
          "text": "CPM = Impression / Cost"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "CPM (Cost Per Mille) là chi phí trên 1.000 lượt hiển thị: CPM = (Cost / Impression) × 1.000.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_039",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Trong phễu E-Commerce, chỉ số AOV (Average Order Value) được tính bằng công thức nào?",
      "options": [
        {
          "id": "opt1",
          "text": "AOV = Revenue / Order"
        },
        {
          "id": "opt2",
          "text": "AOV = Cost / Revenue"
        },
        {
          "id": "opt3",
          "text": "AOV = Order / Click"
        },
        {
          "id": "opt4",
          "text": "AOV = Cost / Order"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "AOV (Giá trị trung bình trên mỗi đơn hàng) = Tổng doanh thu (Revenue) / Tổng số đơn hàng (Order).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_040",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Chỉ số CiR (Cost Income Ratio) và ROAS (Return on Ads Spend) có mối quan hệ toán học như thế nào?",
      "options": [
        {
          "id": "opt1",
          "text": "CiR và ROAS luôn bằng nhau trong mọi chiến dịch"
        },
        {
          "id": "opt2",
          "text": "CiR = Cost / Revenue, còn ROAS = Revenue / Cost (tức là nghịch đảo của nhau khi xét cùng chi phí quảng cáo)"
        },
        {
          "id": "opt3",
          "text": "ROAS = Cost × Revenue, còn CiR = Cost + Revenue"
        },
        {
          "id": "opt4",
          "text": "CiR = Click / Order, còn ROAS = Order / Impression"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "CiR = Cost / Revenue (tỷ lệ chi phí trên doanh thu) và ROAS = Sales (Revenue) / Ads Cost (doanh thu thu về trên mỗi đồng chi phí quảng cáo).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_041",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Một chiến dịch quảng cáo của Shop X có 100.000 lượt hiển thị (Impression), 2.000 lượt nhấp (Click) với chi phí 2.000.000đ. Chỉ số CTR và CPC lần lượt là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "CTR = 2% và CPC = 1.000đ"
        },
        {
          "id": "opt2",
          "text": "CTR = 0,2% và CPC = 10.000đ"
        },
        {
          "id": "opt3",
          "text": "CTR = 4% và CPC = 2.000đ"
        },
        {
          "id": "opt4",
          "text": "CTR = 20% và CPC = 20đ"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "CTR = 2.000 / 100.000 = 2%. CPC = 2.000.000 / 2.000 = 1.000đ/click.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_042",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Shop X chi 2.000.000đ quảng cáo, thu về 2.000 lượt click, 80 đơn đặt hàng và doanh thu 16.000.000đ. Tỷ lệ chuyển đổi (CR), CPO và ROAS lần lượt là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "CR = 4%, CPO = 25.000đ, ROAS = 8"
        },
        {
          "id": "opt2",
          "text": "CR = 4%, CPO = 200.000đ, ROAS = 8"
        },
        {
          "id": "opt3",
          "text": "CR = 2%, CPO = 25.000đ, ROAS = 16"
        },
        {
          "id": "opt4",
          "text": "CR = 8%, CPO = 20.000đ, ROAS = 4"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "CR = 80 / 2.000 = 4%; CPO = 2.000.000 / 80 = 25.000đ; ROAS = 16.000.000 / 2.000.000 = 8.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_043",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "HARD",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Tiếp theo số liệu Shop X: chi quảng cáo 2.000.000đ tạo ra 80 đơn đặt hàng, nhưng có 10 đơn bị hoàn (giao không thành công). Tỷ lệ giao thành công và CPO thực (chỉ tính trên đơn giao thành công) là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "Tỷ lệ giao thành công = 70% và CPO thực = 20.000đ"
        },
        {
          "id": "opt2",
          "text": "Tỷ lệ giao thành công = 80% và CPO thực = 25.000đ"
        },
        {
          "id": "opt3",
          "text": "Tỷ lệ giao thành công = 90% và CPO thực = 22.222đ"
        },
        {
          "id": "opt4",
          "text": "Tỷ lệ giao thành công = 87,5% và CPO thực ≈ 28.571đ (≈ 28.600đ)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Số đơn giao thành công = 80 - 10 = 70 đơn. Tỷ lệ giao thành công = 70 / 80 = 87,5%. CPO thực = 2.000.000 / 70 ≈ 28.571đ (tăng ~14% so với CPO danh nghĩa 25.000đ).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_044",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Một shop mỹ phẩm chạy quảng cáo hết 3.000.000đ, đạt 150.000 lượt hiển thị. Chỉ số CPM của chiến dịch này là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "2.000đ"
        },
        {
          "id": "opt2",
          "text": "20.000đ"
        },
        {
          "id": "opt3",
          "text": "200.000đ"
        },
        {
          "id": "opt4",
          "text": "50.000đ"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "CPM = (3.000.000 / 150.000) × 1.000 = 20.000đ cho mỗi 1.000 lượt hiển thị.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_045",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Shop Y bán phụ kiện điện thoại đạt 120 đơn hàng với tổng doanh thu 30.000.000đ, chi phí quảng cáo là 6.000.000đ. Giá trị đơn hàng trung bình (AOV) và tỷ lệ chi phí trên doanh thu (CiR) lần lượt là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "AOV = 250.000đ và CiR = 500%"
        },
        {
          "id": "opt2",
          "text": "AOV = 50.000đ và CiR = 5%"
        },
        {
          "id": "opt3",
          "text": "AOV = 200.000đ và CiR = 25%"
        },
        {
          "id": "opt4",
          "text": "AOV = 250.000đ và CiR = 20%"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "AOV = 30.000.000 / 120 = 250.000đ. CiR = 6.000.000 / 30.000.000 = 20%.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_046",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "HARD",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Một chiến dịch có 5.000 lượt click, tỷ lệ chuyển đổi CR = 3%, AOV = 180.000đ, chi phí quảng cáo 4.500.000đ. Doanh thu và ROAS của chiến dịch là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "Doanh thu = 27.000.000đ và ROAS = 16,67"
        },
        {
          "id": "opt2",
          "text": "Doanh thu = 15.000.000đ và ROAS = 3,33"
        },
        {
          "id": "opt3",
          "text": "Doanh thu = 27.000.000đ và ROAS = 6"
        },
        {
          "id": "opt4",
          "text": "Doanh thu = 9.000.000đ và ROAS = 2"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Số đơn = 5.000 × 3% = 150 đơn. Doanh thu = 150 × 180.000 = 27.000.000đ. ROAS = 27.000.000 / 4.500.000 = 6.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_047",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "HARD",
      "bloomLevel": "ANALYZE",
      "cloCode": "CLO2",
      "content": "Shop Z chi 4.000.000đ quảng cáo thu về 100 đơn đặt hàng. Nếu tỷ lệ hoàn hàng là 20% (chỉ 80 đơn giao thành công), chi phí quảng cáo thực tế trên mỗi đơn giao thành công (CPO thực) tăng thêm bao nhiêu so với CPO danh nghĩa?",
      "options": [
        {
          "id": "opt1",
          "text": "Tăng thêm 10.000đ/đơn (từ 40.000đ lên 50.000đ, tương ứng tăng 25%)"
        },
        {
          "id": "opt2",
          "text": "Không thay đổi, vẫn giữ nguyên 40.000đ/đơn"
        },
        {
          "id": "opt3",
          "text": "Giảm 10.000đ/đơn (từ 40.000đ xuống 30.000đ)"
        },
        {
          "id": "opt4",
          "text": "Tăng thêm 8.000đ/đơn (từ 40.000đ lên 48.000đ, tương ứng tăng 20%)"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "CPO danh nghĩa = 4.000.000 / 100 = 40.000đ. CPO thực = 4.000.000 / 80 = 50.000đ. Mức tăng = 10.000đ/đơn (tăng 25%).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_048",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Trong đo lường hiệu quả tài chính TMĐT, chỉ số NMV (Net Merchandised Value) có nghĩa là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Tổng giá trị của tất cả các đơn hàng giao thành công"
        },
        {
          "id": "opt2",
          "text": "Tổng chi phí chạy quảng cáo trên tất cả các kênh trong một tháng"
        },
        {
          "id": "opt3",
          "text": "Số lượng người theo dõi mới của fanpage trong tuần"
        },
        {
          "id": "opt4",
          "text": "Tổng giá trị của tất cả các đơn bị khách hàng hủy trước khi giao"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 72 định nghĩa NMV (Net Merchandised Value) = Tổng giá trị của tất cả các đơn hàng giao thành công (loại trừ đơn hủy, đơn hoàn).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_049",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Công thức tính chỉ số ROMI (Return on Marketing Investment) được trình bày trong Buổi 1 là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "ROMI = Chi phí marketing / Tổng doanh thu"
        },
        {
          "id": "opt2",
          "text": "ROMI = Doanh thu tăng thêm × Chi phí marketing"
        },
        {
          "id": "opt3",
          "text": "ROMI = Tổng số đơn hàng / Tổng số lượt click"
        },
        {
          "id": "opt4",
          "text": "ROMI = (Doanh thu tăng thêm – Chi phí marketing) / Chi phí marketing"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "ROMI = (Doanh thu tăng thêm – Chi phí marketing) / Chi phí marketing, đo lường mức sinh lời ròng của khoản đầu tư marketing.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_050",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Một chiến dịch E-Marketing tốn chi phí 10.000.000đ và mang lại doanh thu tăng thêm 35.000.000đ. Chỉ số ROMI của chiến dịch này là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "350% (hay 3,5)"
        },
        {
          "id": "opt2",
          "text": "150% (hay 1,5)"
        },
        {
          "id": "opt3",
          "text": "28,6% (hay 0,286)"
        },
        {
          "id": "opt4",
          "text": "250% (hay 2,5)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "ROMI = (35.000.000 – 10.000.000) / 10.000.000 = 25.000.000 / 10.000.000 = 2,5 (tương đương 250%).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_051",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Trong mô hình Chân dung khách hàng mục tiêu (Persona) minh họa (Linh, 22 tuổi, sinh viên TP.HCM), thông tin nào sau đây thuộc phần 'Kỳ vọng giao hàng'?",
      "options": [
        {
          "id": "opt1",
          "text": "Thu nhập từ trợ cấp và làm thêm khoảng 5 triệu/tháng"
        },
        {
          "id": "opt2",
          "text": "Xem review trên TikTok rồi sang Shopee so giá"
        },
        {
          "id": "opt3",
          "text": "Mua mỹ phẩm, đồ ăn vặt và phụ kiện 3–4 đơn/tháng"
        },
        {
          "id": "opt4",
          "text": "Giao hàng trong 2–3 ngày và có thể theo dõi được trạng thái đơn hàng"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Trong Persona của học phần DLG, mục Kỳ vọng giao hàng phản ánh yêu cầu về thời gian giao (2–3 ngày) và khả năng theo dõi vận đơn (tracking).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_052",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Trong hành trình khách hàng 3 giai đoạn (Nhận biết – Cân nhắc – Quyết định), nhóm nội dung nào phù hợp nhất với giai đoạn 'Quyết định'?",
      "options": [
        {
          "id": "opt1",
          "text": "Infographic giới thiệu kiến thức chung và video giải trí ngắn"
        },
        {
          "id": "opt2",
          "text": "Case study, đánh giá khách hàng và chính sách giao hàng & đổi trả rõ ràng"
        },
        {
          "id": "opt3",
          "text": "eBook tổng quan ngành hàng"
        },
        {
          "id": "opt4",
          "text": "Chỉ chạy quảng cáo tăng lượt hiển thị thương hiệu chung chung"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 69 nêu rõ: Nhận biết (Infographic, video ngắn); Cân nhắc (eBook, hàng mẫu, webinar); Quyết định (Case study, đánh giá khách hàng, chính sách giao hàng & đổi trả).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_053",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Trong sơ đồ Customer Journey (Awareness – Consideration – Conversion – Loyalty), hai điểm chạm vận hành quan trọng ở giai đoạn Conversion và Loyalty là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Conversion: gửi hàng mẫu miễn phí; Loyalty: tăng phí vận chuyển"
        },
        {
          "id": "opt2",
          "text": "Conversion: tổ chức webinar; Loyalty: xóa toàn bộ lịch sử đơn hàng"
        },
        {
          "id": "opt3",
          "text": "Conversion: xác nhận đơn, tra cứu vận đơn; Loyalty: giao đúng hẹn, đổi trả dễ dàng"
        },
        {
          "id": "opt4",
          "text": "Conversion: chạy banner nhận diện; Loyalty: ngừng trả lời tin nhắn khách"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 70 nhấn mạnh điểm chạm vận hành: ở Conversion là xác nhận đơn, tra cứu vận đơn; ở Loyalty là giao đúng hẹn và đổi trả dễ.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_054",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Mô hình hành trình khách hàng RACE (Reach – Act – Convert – Engage) gồm 4 giai đoạn tương ứng với tiếng Việt là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Lập kế hoạch – Chạy quảng cáo – Đóng shop – Kiểm toán"
        },
        {
          "id": "opt2",
          "text": "Nhập hàng – Đóng gói – Giao hàng – Hoàn tiền"
        },
        {
          "id": "opt3",
          "text": "Nhận biết (Reach) – Đánh giá (Act) – Mua (Convert) – Giữ chân (Engage)"
        },
        {
          "id": "opt4",
          "text": "Tìm từ khóa – Viết bài – Đăng ảnh – Chốt đơn"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 71 trình bày 4 giai đoạn của RACE: REACH (Nhận biết), ACT (Đánh giá), CONVERT (Mua), ENGAGE (Giữ chân).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_055",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO1",
      "content": "Trong ví dụ ngành Logistics theo mô hình RACE (Slide 71), nội dung 'Công cụ so sánh chi phí tự đóng gói vs thuê kho' phù hợp nhất với giai đoạn nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Không thuộc giai đoạn nào của RACE"
        },
        {
          "id": "opt2",
          "text": "CONVERT (Mua)"
        },
        {
          "id": "opt3",
          "text": "REACH (Nhận biết)"
        },
        {
          "id": "opt4",
          "text": "ENGAGE (Giữ chân)"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Ở giai đoạn CONVERT (Mua), khách hàng cần công cụ tính ROI, hồ sơ năng lực, công cụ so sánh chi phí tự đóng gói vs thuê kho để chốt quyết định.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_056",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO1",
      "content": "Theo bảng ví dụ Logistics trong mô hình RACE, nội dung 'Bản tin mùa sale: lịch chốt đơn, mẹo đóng gói' phù hợp nhất cho giai đoạn nào?",
      "options": [
        {
          "id": "opt1",
          "text": "REACH (Nhận biết)"
        },
        {
          "id": "opt2",
          "text": "ENGAGE (Giữ chân)"
        },
        {
          "id": "opt3",
          "text": "CONVERT (Mua)"
        },
        {
          "id": "opt4",
          "text": "ACT (Đánh giá)"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Giai đoạn ENGAGE (Giữ chân) sử dụng bản tin, nội dung phát triển nghề và cá nhân hóa website để nuôi dưỡng khách hàng hiện hữu.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_057",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Trong bảng KPI theo mục tiêu chiến dịch (Slide 73), nhóm chỉ số 'Install/CPI, App Event/CPA, Retention rate' được dùng cho mục tiêu nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Bán lẻ cửa hàng truyền thống"
        },
        {
          "id": "opt2",
          "text": "Branding"
        },
        {
          "id": "opt3",
          "text": "Lead Generation"
        },
        {
          "id": "opt4",
          "text": "Mobile App"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Mục tiêu Mobile App tập trung đo lượt cài đặt (Install/CPI), sự kiện trong ứng dụng (App Event/CPA) và tỷ lệ giữ chân người dùng (Retention rate).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_058",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Trong bảng KPI theo mục tiêu chiến dịch, nhóm chỉ số 'Lead/CPL, Q.Lead/CPQL, Customer/CAC, MAU/DAU' thuộc mục tiêu nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Mobile App"
        },
        {
          "id": "opt2",
          "text": "Branding"
        },
        {
          "id": "opt3",
          "text": "Lead Generation"
        },
        {
          "id": "opt4",
          "text": "Vận hành kho bãi"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Lead Generation đo lường tin nhắn (CPMessage), khách hàng tiềm năng (CPL), khách hàng tiềm năng chất lượng (CPQL), chi phí có khách hàng mới (CAC) và MAU/DAU.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_059",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Nhóm chỉ số 'Reach/Frequency/CPM, Engagement/CPE/ER, View/CPV/100% view rate, Bounce rate' thường gắn với mục tiêu chiến dịch nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Quản lý tồn kho"
        },
        {
          "id": "opt2",
          "text": "E-commerce chốt đơn trực tiếp"
        },
        {
          "id": "opt3",
          "text": "Branding"
        },
        {
          "id": "opt4",
          "text": "Mobile App Install"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Các chiến dịch Branding sử dụng Reach, Frequency, CPM, Engagement/CPE, View/CPV, Click/CPC, Time on site và Bounce rate.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_060",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Quy trình Digital Marketing Process gồm 4 giai đoạn theo đúng thứ tự nào sau đây?",
      "options": [
        {
          "id": "opt1",
          "text": "Development → Retention → Conversion → Acquisition"
        },
        {
          "id": "opt2",
          "text": "Acquisition → Conversion → Retention → Development"
        },
        {
          "id": "opt3",
          "text": "Retention → Acquisition → Development → Conversion"
        },
        {
          "id": "opt4",
          "text": "Conversion → Development → Acquisition → Retention"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 75 trình bày Digital Marketing Process theo 4 bước: Acquisition (Thu hút) → Conversion (Chuyển đổi) → Retention (Giữ chân) → Development (Phát triển).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_061",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Inbound Marketing được định nghĩa là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Các hoạt động marketing thu hút khách hàng tự tìm tới doanh nghiệp thông qua nội dung và trải nghiệm có giá trị, phù hợp với họ"
        },
        {
          "id": "opt2",
          "text": "Phát tờ rơi tại các ngã tư giờ cao điểm"
        },
        {
          "id": "opt3",
          "text": "Mua danh sách số điện thoại và gọi tư vấn hàng loạt"
        },
        {
          "id": "opt4",
          "text": "Đẩy thông điệp quảng cáo tới càng nhiều người càng tốt bất kể họ có quan tâm hay không"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Inbound Marketing là phương pháp thu hút khách hàng tự tìm đến bằng việc tạo ra nội dung và trải nghiệm hữu ích, được cá nhân hóa cho họ.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_062",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Khái niệm 'Permission Marketing' (Marketing được cấp phép) có nghĩa là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ gửi thông tin tiếp thị và bán hàng khi khách hàng tiềm năng đã đồng ý trước để nhận thông tin"
        },
        {
          "id": "opt2",
          "text": "Được cơ quan quản lý cấp phép treo biển quảng cáo ngoài trời"
        },
        {
          "id": "opt3",
          "text": "Gửi email quảng cáo hàng loạt vào hộp thư rác mà không cần sự đồng ý"
        },
        {
          "id": "opt4",
          "text": "Chạy quảng cáo pop-up che toàn màn hình của người dùng"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Permission Marketing là việc tiếp thị sản phẩm/dịch vụ chỉ khi khách hàng tiềm năng đồng ý trước để nhận thông tin, và là bản chất của Inbound Marketing.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_063",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Theo câu hỏi Quiz trong Buổi 1, phát biểu 'Marketing được cấp phép (Permission Marketing) là Inbound Marketing' Đúng hay Sai?",
      "options": [
        {
          "id": "opt1",
          "text": "Sai, Permission Marketing chỉ là phát tờ rơi"
        },
        {
          "id": "opt2",
          "text": "Sai, hai khái niệm này hoàn toàn đối lập nhau"
        },
        {
          "id": "opt3",
          "text": "Sai, Permission Marketing là Outbound Marketing"
        },
        {
          "id": "opt4",
          "text": "Đúng"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 77 & 82 khẳng định Inbound Marketing được ngụ ý là marketing được cấp phép (Permission Marketing).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_064",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Outbound Marketing có đặc trưng cốt lõi nào sau đây?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ sử dụng blog chuyên môn và podcast hữu ích"
        },
        {
          "id": "opt2",
          "text": "Chỉ tiếp cận những người đã chủ động tìm kiếm từ khóa trên Google"
        },
        {
          "id": "opt3",
          "text": "Cố gắng đẩy thông điệp marketing ra trước càng nhiều người càng tốt, bất kể nội dung đó có phù hợp hay được chào đón hay không"
        },
        {
          "id": "opt4",
          "text": "Hoàn toàn miễn phí và không cần ngân sách truyền thông"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Outbound Marketing là cách tiếp cận 'đẩy' thông điệp tới số đông đại chúng (quảng cáo, telemarketing, flyers, email spam) bất kể mức độ liên quan.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_065",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Công cụ nào sau đây thuộc nhóm Inbound Marketing?",
      "options": [
        {
          "id": "opt1",
          "text": "Telemarketing, Flyers (tờ rơi), Email mua danh sách/spam"
        },
        {
          "id": "opt2",
          "text": "Gọi điện thoại tự động chào mời vay vốn"
        },
        {
          "id": "opt3",
          "text": "Blogs, Podcasts, Whitepapers, SEO, Social Media Marketing, Email opt-in (đăng ký nhận tin)"
        },
        {
          "id": "opt4",
          "text": "Banner quảng cáo gián đoạn và thư trực tiếp không xin phép"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 80 phân loại rõ Inbound gồm: Blogs, Podcasts, Whitepapers, SEO, Social Media Marketing, Email opt-in; còn Outbound gồm Advertising, Direct mail, Email mua danh sách/spam, Telemarketing, Flyers.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_066",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Vì sao Email Marketing có thể vừa thuộc Inbound vừa thuộc Outbound tùy cách triển khai?",
      "options": [
        {
          "id": "opt1",
          "text": "Email gửi vào ban ngày là Inbound, gửi vào ban đêm là Outbound"
        },
        {
          "id": "opt2",
          "text": "Email gửi bằng Gmail là Inbound, gửi bằng Outlook là Outbound"
        },
        {
          "id": "opt3",
          "text": "Email opt-in (khách tự đăng ký nhận tin) là Inbound; còn email mua danh sách hoặc gửi spam là Outbound"
        },
        {
          "id": "opt4",
          "text": "Email có đính kèm hình ảnh là Inbound, email chỉ có chữ là Outbound"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 80 phân biệt rất rõ: Email opt-in (đăng ký nhận tin) thuộc Inbound Marketing, còn Email mua danh sách / spam thuộc Outbound Marketing.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_067",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Theo Slide 81, ba trụ cột chính để thực hiện Inbound Marketing là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Search (SEM), Share (SMM) và Content (CM)"
        },
        {
          "id": "opt2",
          "text": "COD, FBS và 3PL"
        },
        {
          "id": "opt3",
          "text": "Giá vốn, Phí sàn và Thuế"
        },
        {
          "id": "opt4",
          "text": "Telemarketing, Flyers và Billboard"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 81 nêu 3 trụ cột thực hiện Inbound Marketing: Search (SEM), Share (SMM) và Content (Content Marketing - CM).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_068",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Trong câu hỏi Quiz cuối Buổi 1: 'Loại nào dưới đây là một công cụ của Inbound Marketing?' (A. Email mua danh sách, B. Banner, C. Facebook status, D. Không có cái nào), đáp án đúng là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Email mua danh sách"
        },
        {
          "id": "opt2",
          "text": "Không có cái nào"
        },
        {
          "id": "opt3",
          "text": "Banner quảng cáo trả phí"
        },
        {
          "id": "opt4",
          "text": "Facebook status (thuộc Social Media Marketing / nội dung chia sẻ thu hút)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Email mua danh sách và Banner là công cụ Outbound; Facebook status (chia sẻ nội dung hữu ích trên mạng xã hội) là công cụ của Inbound Marketing.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_069",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Yếu tố nào sau đây KHÔNG phải là lý do khiến Inbound Marketing ngày càng được doanh nghiệp vừa và nhỏ (SMEs) ưu tiên hơn Outbound Marketing?",
      "options": [
        {
          "id": "opt1",
          "text": "Sự phát triển của Owned Media và Earned Media giúp bớt phụ thuộc vào Paid Media đắt đỏ"
        },
        {
          "id": "opt2",
          "text": "Inbound Marketing không cần tạo bất kỳ nội dung nào và có ngay khách hàng trong 5 phút"
        },
        {
          "id": "opt3",
          "text": "Hành vi người tiêu dùng chuyển từ thụ động sang chủ động tìm kiếm và tạo ra thông tin"
        },
        {
          "id": "opt4",
          "text": "Thu hút được khách hàng tiềm năng chất lượng hơn dẫn đến tỷ lệ chuyển đổi tốt hơn"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Inbound Marketing thực tế đòi hỏi đầu tư sáng tạo nội dung và thời gian tích lũy, không phải 'không cần tạo nội dung'.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_070",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Trong Key Takeaways của Buổi 1, câu khẳng định 'Không có ______ thì không được gọi là E-Marketing' điền từ nào là chính xác nhất?",
      "options": [
        {
          "id": "opt1",
          "text": "đo lường"
        },
        {
          "id": "opt2",
          "text": "báo giấy"
        },
        {
          "id": "opt3",
          "text": "cửa hàng mặt tiền"
        },
        {
          "id": "opt4",
          "text": "nhân viên phát tờ rơi"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 83 nhấn mạnh nguyên tắc cốt lõi: 'Không có đo lường thì không được gọi là E-Marketing'.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_071",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Theo cấu trúc đánh giá học phần E-Marcomme (K23-DLG), tỷ trọng điểm Quá trình và điểm Cuối kỳ là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "Quá trình 50% và Cuối kỳ 50%"
        },
        {
          "id": "opt2",
          "text": "Quá trình 60% và Cuối kỳ 40%"
        },
        {
          "id": "opt3",
          "text": "Quá trình 30% và Cuối kỳ 70%"
        },
        {
          "id": "opt4",
          "text": "Quá trình 20% và Cuối kỳ 80%"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 9–10 quy định điểm kết quả học tập gồm 50% Quá trình (Thuyết trình nhóm 80%, Kiểm tra trắc nghiệm giữa kỳ 20%, điểm cộng) và 50% Cuối kỳ (Tiểu luận cuối kỳ online).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_072",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "So với quảng cáo truyền thống (TV, báo in), xu hướng chi tiêu quảng cáo hiển thị trong giai đoạn 2011–2023 (dữ liệu Enders Analysis, AA/WARC tại Anh) cho thấy điều gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Tỷ trọng chi tiêu quảng cáo Internet tăng mạnh từ 10% lên khoảng 54%, trong khi TV và báo in giảm dần"
        },
        {
          "id": "opt2",
          "text": "Báo in tăng trưởng mạnh nhất và chiếm hơn 60% ngân sách quảng cáo"
        },
        {
          "id": "opt3",
          "text": "Quảng cáo Internet giảm từ 54% xuống còn 10%"
        },
        {
          "id": "opt4",
          "text": "Tỷ trọng của TV, báo in và Internet không thay đổi suốt 12 năm"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 54 minh họa chi tiêu quảng cáo Internet tăng từ 10% (2011) lên ~54% (2023f), vượt xa các kênh truyền thống như TV và báo in.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_073",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "ANALYZE",
      "cloCode": "CLO2",
      "content": "Nếu một chiến dịch quảng cáo có CTR rất cao (5%) nhưng CR rất thấp (0,2%), vấn đề nhiều khả năng nằm ở đâu nhất?",
      "options": [
        {
          "id": "opt1",
          "text": "Quảng cáo chưa được hiển thị đến bất kỳ người dùng nào"
        },
        {
          "id": "opt2",
          "text": "Mẫu quảng cáo hấp dẫn khiến khách click nhiều, nhưng trang sản phẩm (giá, hình ảnh, đánh giá, chính sách giao hàng/ưu đãi) chưa đủ thuyết phục để chốt đơn"
        },
        {
          "id": "opt3",
          "text": "Chi phí CPM quá thấp nên hệ thống không cho đặt hàng"
        },
        {
          "id": "opt4",
          "text": "Khách hàng không nhìn thấy hình ảnh quảng cáo trên bảng tin"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "CTR cao chứng tỏ quảng cáo thu hút lượt nhấp tốt (Upper funnel), nhưng CR thấp cho thấy điểm nghẽn nằm ở trang đích/trang sản phẩm (giá, review, mô tả, phí ship, độ tin cậy).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_074",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "ANALYZE",
      "cloCode": "CLO2",
      "content": "Ngược lại, nếu một chiến dịch có CTR rất thấp (0,3%) nhưng những người đã click lại mua rất nhiều (CR = 10%), shop nên ưu tiên tối ưu khâu nào trước?",
      "options": [
        {
          "id": "opt1",
          "text": "Tắt hoàn toàn trang chi tiết sản phẩm"
        },
        {
          "id": "opt2",
          "text": "Giảm chất lượng sản phẩm để hạ giá bán"
        },
        {
          "id": "opt3",
          "text": "Tăng tỷ lệ hoàn hàng lên mức cao hơn"
        },
        {
          "id": "opt4",
          "text": "Tối ưu hình ảnh, tiêu đề, thông điệp mẫu quảng cáo hoặc nhắm chọn đối tượng để tăng tỷ lệ nhấp (CTR)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "CR cao (10%) chứng tỏ trang sản phẩm và ưu đãi chốt đơn tốt, nhưng CTR thấp (0,3%) cho thấy mẫu quảng cáo hoặc tệp tiếp cận chưa đủ hấp dẫn để khách click vào xem.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_075",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Shop A chi 5.000.000đ quảng cáo, thu được 250.000 lượt hiển thị, 5.000 lượt click và 200 đơn hàng (AOV = 250.000đ). Chỉ số CTR, CPC, CR và ROAS lần lượt là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "CTR = 2%, CPC = 1.000đ, CR = 4%, ROAS = 10"
        },
        {
          "id": "opt2",
          "text": "CTR = 4%, CPC = 2.000đ, CR = 2%, ROAS = 5"
        },
        {
          "id": "opt3",
          "text": "CTR = 5%, CPC = 500đ, CR = 8%, ROAS = 10"
        },
        {
          "id": "opt4",
          "text": "CTR = 2%, CPC = 1.000đ, CR = 4%, ROAS = 5"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "CTR = 5.000/250.000 = 2%; CPC = 5.000.000/5.000 = 1.000đ; CR = 200/5.000 = 4%; Doanh thu = 200 × 250.000 = 50.000.000đ ⇒ ROAS = 50.000.000/5.000.000 = 10.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_076",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "HARD",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Một shop chạy quảng cáo với CPC = 1.500đ và CR = 3%. Chi phí quảng cáo trung bình cho mỗi đơn đặt hàng (CPO) là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "30.000đ"
        },
        {
          "id": "opt2",
          "text": "50.000đ"
        },
        {
          "id": "opt3",
          "text": "15.000đ"
        },
        {
          "id": "opt4",
          "text": "45.000đ"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Ta có CPO = Cost / Order = (Cost / Click) / (Order / Click) = CPC / CR = 1.500 / 0,03 = 50.000đ.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_077",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "HARD",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Nếu một chiến dịch có ROAS = 5, thì tỷ lệ chi phí quảng cáo trên doanh thu (CiR) tương ứng là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "20%"
        },
        {
          "id": "opt2",
          "text": "50%"
        },
        {
          "id": "opt3",
          "text": "25%"
        },
        {
          "id": "opt4",
          "text": "5%"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "CiR = 1 / ROAS = 1 / 5 = 0,20 = 20%.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_078",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "HARD",
      "bloomLevel": "ANALYZE",
      "cloCode": "CLO2",
      "content": "Một shop có AOV = 300.000đ và biên lợi nhuận gộp trước quảng cáo là 30% (90.000đ/đơn). Để chiến dịch quảng cáo đạt điểm hòa vốn (chưa tính hoàn hàng), mức ROAS tối thiểu cần đạt là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "ROAS = 1,0 (tương ứng CiR = 100%)"
        },
        {
          "id": "opt2",
          "text": "ROAS = 0,3 (tương ứng CiR = 333%)"
        },
        {
          "id": "opt3",
          "text": "ROAS = 10 (tương ứng CiR = 10%)"
        },
        {
          "id": "opt4",
          "text": "ROAS ≈ 3,33 (tương ứng CiR ≤ 30%)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Để hòa vốn, chi phí quảng cáo không vượt quá lợi nhuận gộp (30% doanh thu), tức CiR ≤ 30% ⇒ ROAS ≥ 1 / 0,30 ≈ 3,33.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_079",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Trong mô hình POE, khi một thương hiệu chạy quảng cáo Facebook để kéo người dùng về đọc bài blog trên website của mình, sau đó bài viết hay được cộng đồng chia sẻ tự nhiên hàng nghìn lần, chuỗi kênh đang phối hợp theo thứ tự nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Paid Media → Owned Media → Earned Media"
        },
        {
          "id": "opt2",
          "text": "Chỉ sử dụng duy nhất Paid Media"
        },
        {
          "id": "opt3",
          "text": "Owned Media → Earned Media → Paid Media"
        },
        {
          "id": "opt4",
          "text": "Earned Media → Paid Media → Owned Media"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Facebook Ads (Paid) đưa traffic về Blog trên Website (Owned), rồi cộng đồng tự nguyện chia sẻ (Earned).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_080",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Ví dụ nào sau đây minh họa cho việc ứng dụng công nghệ AR (Augmented Reality) trong đa dạng hóa trải nghiệm mua sắm?",
      "options": [
        {
          "id": "opt1",
          "text": "Khách hàng thanh toán tiền mặt cho shipper khi nhận hàng"
        },
        {
          "id": "opt2",
          "text": "Khách hàng điền thông tin địa chỉ nhận hàng vào mẫu đặt hàng"
        },
        {
          "id": "opt3",
          "text": "Khách hàng dùng camera điện thoại thử màu son hoặc đặt thử mẫu ghế sofa vào phòng khách thực tế trước khi mua"
        },
        {
          "id": "opt4",
          "text": "Shop gửi tin nhắn xác nhận đơn hàng qua SMS"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "AR (Thực tế tăng cường) lồng ghép hình ảnh số của sản phẩm vào không gian thật qua màn hình thiết bị để hỗ trợ quyết định mua sắm.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_081",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Vì sao tốc độ phản hồi của chuỗi cung ứng như Zara hay Shein lại là lợi thế cạnh tranh lớn trong kỷ nguyên E-Marketing?",
      "options": [
        {
          "id": "opt1",
          "text": "Vì xu hướng tiêu dùng online thay đổi rất nhanh; sản xuất lô nhỏ dựa trên dữ liệu giúp đáp ứng đúng thị hiếu và giảm rủi ro tồn kho ế ẩm"
        },
        {
          "id": "opt2",
          "text": "Vì sản xuất lô nhỏ luôn làm thời gian thiết kế kéo dài trên 6 tháng"
        },
        {
          "id": "opt3",
          "text": "Vì họ không cần sử dụng bất kỳ dữ liệu bán hàng nào"
        },
        {
          "id": "opt4",
          "text": "Vì khách hàng online thích chờ đợi 3 tháng mới nhận được hàng"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Kết hợp dữ liệu xu hướng online với sản xuất lô nhỏ và giao nhanh giúp bắt kịp trend nhanh chóng và tối ưu tồn kho.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_082",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Trong Slide 74 của Buổi 1, bước đầu tiên và bước cuối cùng trong 8 bước lập E-Marketing Plan là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Bước 1: Nghiên cứu thị trường; Bước 8: Theo dõi hiệu quả hoạt động & tối ưu, điều chỉnh kế hoạch"
        },
        {
          "id": "opt2",
          "text": "Bước 1: Chạy quảng cáo; Bước 8: Đặt tên shop"
        },
        {
          "id": "opt3",
          "text": "Bước 1: Đóng gói hàng; Bước 8: Phân tích khách hàng"
        },
        {
          "id": "opt4",
          "text": "Bước 1: Tính toán ngân sách; Bước 8: Nghiên cứu thị trường"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "8 bước E-Marketing Plan bắt đầu từ Bước 1 (Nghiên cứu thị trường) và khép vòng lặp ở Bước 8 (Theo dõi hiệu quả & tối ưu, điều chỉnh kế hoạch).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_083",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Trong nhóm chỉ số đo lường Social Media (Slide 72), các chỉ số nào phản ánh mức độ tương tác và chất lượng nội dung video?",
      "options": [
        {
          "id": "opt1",
          "text": "Tỷ lệ giao hàng trễ và số kiện hàng rỗng"
        },
        {
          "id": "opt2",
          "text": "Engagement/Interaction, Video View và Video Completion"
        },
        {
          "id": "opt3",
          "text": "Số lượng hóa đơn VAT đã xuất"
        },
        {
          "id": "opt4",
          "text": "Giá vốn hàng bán và phí lưu kho"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Social Media đo lường: Followers/Subscribers, Reach, Impression, Audience growth rate, Engagement/Interaction, Video View, Video completion...",
      "points": 1
    },
    {
      "id": "q_emarc_b1_084",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Điểm giống nhau giữa Paid Media, Owned Media và Earned Media là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Đều không thể bị ảnh hưởng bởi trải nghiệm giao hàng của khách"
        },
        {
          "id": "opt2",
          "text": "Đều thuộc quyền sở hữu hoàn toàn của doanh nghiệp"
        },
        {
          "id": "opt3",
          "text": "Đều bắt buộc phải trả phí trực tiếp cho nền tảng quảng cáo"
        },
        {
          "id": "opt4",
          "text": "Đều là các nhóm kênh truyền thông phối hợp trong hệ sinh thái E-Marketing để dẫn dắt khách hàng qua hành trình mua sắm"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Mô hình POE kết hợp cả 3 nhóm kênh theo từng giai đoạn hành trình khách hàng (Awareness → Consideration → Conversion → Loyalty).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_085",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO1",
      "content": "Một doanh nghiệp mới ra mắt thương hiệu thời trang local brand với ngân sách hạn chế. Cách kết hợp giữa Branding và Performance Marketing nào là hợp lý nhất theo bài học?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ chạy quảng cáo giảm giá sốc và thổi phồng công dụng, bỏ qua chất lượng giao hàng"
        },
        {
          "id": "opt2",
          "text": "Chi 100% ngân sách vào biển quảng cáo ngoài trời và không đo lường doanh số online"
        },
        {
          "id": "opt3",
          "text": "Kết hợp song song: xây dựng hình ảnh thương hiệu/gian hàng đáng tin cậy, nội dung hữu ích đi cùng quảng cáo chuyển đổi để tối ưu cả doanh số ngắn hạn lẫn tài sản dài hạn"
        },
        {
          "id": "opt4",
          "text": "Không cần xây dựng nhận diện vì khách hàng online không quan tâm thương hiệu"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Bài học nhấn mạnh Performance Marketing cần đi cùng Branding (uy tín, chất lượng, trải nghiệm) để giảm CPO và phát triển bền vững.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_086",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Trong phễu Marketing, các thuật ngữ viết tắt TOFU, MOFU, BOFU lần lượt tương ứng với các giai đoạn nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Nhận biết (Top of Funnel) – Cân nhắc (Middle of Funnel) – Quyết định/Chuyển đổi (Bottom of Funnel)"
        },
        {
          "id": "opt2",
          "text": "Tạo shop – Đăng hàng – Đóng gói"
        },
        {
          "id": "opt3",
          "text": "Quảng cáo – Livestream – Khuyến mãi"
        },
        {
          "id": "opt4",
          "text": "Thanh toán – Vận chuyển – Hoàn hàng"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "TOFU (Top of Funnel = Nhận biết), MOFU (Middle of Funnel = Cân nhắc), BOFU (Bottom of Funnel = Quyết định/Chuyển đổi).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_087",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Một bài đăng quảng cáo trên Facebook có 50.000 lượt hiển thị và 750 lượt nhấp. Tỷ lệ CTR của bài đăng này là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "15%"
        },
        {
          "id": "opt2",
          "text": "0,15%"
        },
        {
          "id": "opt3",
          "text": "6,67%"
        },
        {
          "id": "opt4",
          "text": "1,5%"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "CTR = 750 / 50.000 = 0,015 = 1,5%.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_088",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Shop B có 1.600 lượt click vào trang sản phẩm, tạo ra 64 đơn đặt hàng. Trong đó có 4 đơn bị hủy và 4 đơn giao không thành công (hoàn về). Tỷ lệ giao thành công so với đơn đặt hàng là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "87,5%"
        },
        {
          "id": "opt2",
          "text": "80%"
        },
        {
          "id": "opt3",
          "text": "93,75%"
        },
        {
          "id": "opt4",
          "text": "90%"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Đơn giao thành công = 64 - 4 - 4 = 56 đơn. Tỷ lệ giao thành công = 56 / 64 = 87,5%.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_089",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "HARD",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Một shop bán 100 đơn hàng với AOV = 220.000đ, nhưng có 15 đơn bị hoàn trả không tạo doanh thu thật. Giá trị NMV (Net Merchandised Value) của shop trong kỳ là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "25.300.000đ"
        },
        {
          "id": "opt2",
          "text": "22.000.000đ"
        },
        {
          "id": "opt3",
          "text": "3.300.000đ"
        },
        {
          "id": "opt4",
          "text": "18.700.000đ"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Số đơn giao thành công = 100 - 15 = 85 đơn. NMV = 85 × 220.000 = 18.700.000đ.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_090",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Hoạt động nào sau đây thuộc 'Hàng hóa dịch vụ được số hóa' trong bối cảnh phát triển của E-Marketing?",
      "options": [
        {
          "id": "opt1",
          "text": "Nông sản tươi sống chưa qua sơ chế"
        },
        {
          "id": "opt2",
          "text": "Xi măng, sắt thép xây dựng"
        },
        {
          "id": "opt3",
          "text": "Phần mềm/Cloud, phim ảnh trực tuyến, báo/tạp chí điện tử, sách điện tử (e-book)"
        },
        {
          "id": "opt4",
          "text": "Bàn ghế gỗ nguyên khối"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 26 liệt kê 4 nhóm hàng hóa dịch vụ số hóa tiêu biểu: Phần mềm/Cloud, Truyền hình/phim ảnh, Báo/tạp chí và Sách.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_091",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Trong Slide 56 về những vấn đề của Performance Marketing, ví dụ 'quảng cáo sai sự thật, thổi phồng công dụng' phản ánh rủi ro thuộc nhóm nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Thiếu công cụ đo lường lượt nhấp chuột"
        },
        {
          "id": "opt2",
          "text": "Không có nền tảng mạng xã hội để đăng bài"
        },
        {
          "id": "opt3",
          "text": "Tốc độ Internet quá chậm"
        },
        {
          "id": "opt4",
          "text": "Quy định pháp luật và tự điều chỉnh (vi phạm Luật Quảng cáo)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Áp lực ra đơn nhanh dễ dẫn đến quảng cáo sai sự thật, thổi phồng công dụng, vi phạm Luật Quảng cáo và các quy định kiểm duyệt của nền tảng.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_092",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Tác giả nào được giới thiệu trong Buổi 1 là 'The Father of Modern Marketing' (Cha đẻ của Marketing hiện đại)?",
      "options": [
        {
          "id": "opt1",
          "text": "Henry Ford"
        },
        {
          "id": "opt2",
          "text": "Philip Kotler"
        },
        {
          "id": "opt3",
          "text": "John Maynard Keynes"
        },
        {
          "id": "opt4",
          "text": "Adam Smith"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 7 giới thiệu Philip Kotler – The Father of Modern Marketing cùng danh mục các đầu sách marketing kinh điển.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_093",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Khi khách hàng tìm kiếm từ khóa trên Google và nhấp vào một bài viết chia sẻ kinh nghiệm chọn mua sản phẩm trên website của shop (không có chữ 'Tài trợ'), đây là sự kết hợp giữa hai khái niệm nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Inbound Marketing và Owned Media (thông qua SEO)"
        },
        {
          "id": "opt2",
          "text": "Outbound Marketing và Paid Media"
        },
        {
          "id": "opt3",
          "text": "Telemarketing và Earned Media"
        },
        {
          "id": "opt4",
          "text": "Quảng cáo truyền thống và Direct Mail"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Khách chủ động tìm kiếm và tự tìm tới bài viết trên website của doanh nghiệp là Inbound Marketing triển khai trên Owned Media nhờ SEO.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_094",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Trong hành trình khách hàng theo mô hình RACE (Slide 71), kênh 'Email chào mừng & nuôi dưỡng, livechat' được ưu tiên sử dụng ở giai đoạn nào?",
      "options": [
        {
          "id": "opt1",
          "text": "ACT (Đánh giá)"
        },
        {
          "id": "opt2",
          "text": "ENGAGE (Giữ chân)"
        },
        {
          "id": "opt3",
          "text": "REACH (Nhận biết)"
        },
        {
          "id": "opt4",
          "text": "Không dùng trong mô hình RACE"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 71 phân bổ kênh: REACH (SEO, MXH, pop-up); ACT (Email chào mừng & nuôi dưỡng, livechat); CONVERT (Email từ sales, webinar); ENGAGE (Bản tin, cá nhân hóa website).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_095",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO1",
      "content": "Một sinh viên lập Persona cho sản phẩm 'Bình giữ nhiệt in tên theo yêu cầu' nhắm vào sinh viên đại học. Yếu tố 'Sợ hình in bị bong tróc, giao hàng lâu trễ ngày tặng quà' nên được xếp vào mục nào của Persona?",
      "options": [
        {
          "id": "opt1",
          "text": "Nghề nghiệp"
        },
        {
          "id": "opt2",
          "text": "Rào cản (Barriers / Pain points)"
        },
        {
          "id": "opt3",
          "text": "Kênh mua sắm"
        },
        {
          "id": "opt4",
          "text": "Thu nhập hàng tháng"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Những nỗi lo ngăn khách hàng chốt đơn (sợ hàng kém chất lượng, giao lâu, đổi trả phiền) thuộc mục Rào cản trong khung Persona.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_096",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "HARD",
      "bloomLevel": "ANALYZE",
      "cloCode": "CLO2",
      "content": "Hai chiến dịch quảng cáo đều có ngân sách 3.000.000đ và AOV = 200.000đ. Chiến dịch 1 tạo 60 đơn đặt hàng nhưng hoàn 15 đơn; Chiến dịch 2 tạo 52 đơn đặt hàng và chỉ hoàn 2 đơn. Chiến dịch nào hiệu quả thực tế hơn xét theo CPO thực và NMV?",
      "options": [
        {
          "id": "opt1",
          "text": "Chiến dịch 2 hiệu quả hơn (50 đơn thành công, CPO thực = 60.000đ, NMV = 10.000.000đ) so với Chiến dịch 1 (45 đơn thành công, CPO thực ≈ 66.667đ, NMV = 9.000.000đ)"
        },
        {
          "id": "opt2",
          "text": "Chiến dịch 1 hiệu quả hơn vì có 60 đơn đặt hàng ban đầu"
        },
        {
          "id": "opt3",
          "text": "Hai chiến dịch hiệu quả hoàn toàn như nhau vì cùng ngân sách 3.000.000đ"
        },
        {
          "id": "opt4",
          "text": "Không thể so sánh vì thiếu chỉ số lượt hiển thị"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Chiến dịch 1 chỉ giao thành công 45 đơn (NMV 9 triệu, CPO thực ~66,7k); Chiến dịch 2 giao thành công 50 đơn (NMV 10 triệu, CPO thực 60k). Do đó Chiến dịch 2 hiệu quả thực tế cao hơn.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_097",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Trong mô hình Integrated Digital Marketing (Slide 49), ba câu hỏi cốt lõi mà hoạt động Data-Driven cần trả lời là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Thu hút thế nào? Giữ chân thế nào? Khách mua hàng từ đâu và kênh nào hiệu quả/hiệu suất?"
        },
        {
          "id": "opt2",
          "text": "Thuê mặt bằng ở đâu? In bao nhiêu tờ rơi? Mua mấy xe tải?"
        },
        {
          "id": "opt3",
          "text": "Có nên đóng cửa website không? Có nên bỏ đo lường không?"
        },
        {
          "id": "opt4",
          "text": "Đặt tên công ty màu gì? Văn phòng ở tầng mấy? Lương giám đốc bao nhiêu?"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 49 đặt 3 câu hỏi trọng tâm cho Integrated Digital Marketing theo hướng dữ liệu: Thu hút? Giữ chân? Khách mua từ đâu & kênh nào hiệu quả/hiệu suất?",
      "points": 1
    },
    {
      "id": "q_emarc_b1_098",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Tại sao một bài đánh giá tích cực có hình ảnh thực tế của người mua trên Shopee vừa được xem là Earned Media, vừa tác động mạnh đến giai đoạn BOFU (Quyết định)?",
      "options": [
        {
          "id": "opt1",
          "text": "Vì đánh giá đó chỉ hiển thị cho người chưa từng vào sàn TMĐT"
        },
        {
          "id": "opt2",
          "text": "Vì shop có thể tự ý sửa nội dung đánh giá của khách hàng bất cứ lúc nào"
        },
        {
          "id": "opt3",
          "text": "Vì shop phải trả phí đấu thầu CPC cho từng lượt đọc đánh giá"
        },
        {
          "id": "opt4",
          "text": "Vì đó là nội dung do khách hàng tự tạo với độ tin cậy cao, giúp tháo gỡ rào cản nghi ngờ ngay trước khi người mua mới bấm đặt hàng"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Review thật của khách là Earned Media có uy tín rất cao và là bằng chứng xã hội quan trọng ở giai đoạn Quyết định (BOFU).",
      "points": 1
    },
    {
      "id": "q_emarc_b1_099",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Một shop đặt mục tiêu đạt 100 đơn hàng trong tháng từ quảng cáo với tỷ lệ chuyển đổi trung bình CR = 2,5% và CTR = 2%. Shop cần tối thiểu bao nhiêu lượt click và bao nhiêu lượt hiển thị (Impression)?",
      "options": [
        {
          "id": "opt1",
          "text": "250 lượt click và 50.000 lượt hiển thị"
        },
        {
          "id": "opt2",
          "text": "2.500 lượt click và 100.000 lượt hiển thị"
        },
        {
          "id": "opt3",
          "text": "4.000 lượt click và 80.000 lượt hiển thị"
        },
        {
          "id": "opt4",
          "text": "4.000 lượt click và 200.000 lượt hiển thị"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Click cần = 100 / 2,5% = 4.000 click. Impression cần = 4.000 / 2% = 200.000 lượt hiển thị.",
      "points": 1
    },
    {
      "id": "q_emarc_b1_100",
      "chapterCategory": "Buổi 1: Tổng quan về E-Marketing",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Trong câu chuyện Logistics hỗ trợ E-Marketing (Slide 28), kết luận 'Logistics tốt giúp E-Marketing hứa được điều gì'?",
      "options": [
        {
          "id": "opt1",
          "text": "Loại bỏ hoàn toàn nhu cầu làm nội dung và quảng cáo"
        },
        {
          "id": "opt2",
          "text": "Giao nhanh – Freeship – Đổi trả dễ"
        },
        {
          "id": "opt3",
          "text": "Bán giá cao gấp đôi đối thủ mà vẫn không cần hình ảnh đẹp"
        },
        {
          "id": "opt4",
          "text": "Không cần trả thuế – Không cần đóng gói – Không cần chăm sóc khách"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 28 kết luận: Hạ tầng logistics tốt (giao nhanh, COD, kho fulfillment) là nền tảng để E-Marketing tự tin đưa ra cam kết 'giao nhanh – freeship – đổi trả dễ'.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_001",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Theo Luật Thương mại điện tử số 122/2025/QH15 (Điều 3 khoản 1, có hiệu lực từ 01/7/2026), 'Hoạt động thương mại điện tử' được định nghĩa như thế nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ là hoạt động bán hàng trên ứng dụng Shopee và TikTok Shop"
        },
        {
          "id": "opt2",
          "text": "Chỉ là hoạt động xuất nhập khẩu hàng hóa qua đường biển"
        },
        {
          "id": "opt3",
          "text": "Là hoạt động trao đổi hàng hóa bắt buộc phải thanh toán bằng tiền mặt"
        },
        {
          "id": "opt4",
          "text": "Là hoạt động thương mại được thực hiện một phần hoặc toàn bộ bằng phương tiện điện tử"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 8 Buổi 3 trích dẫn Luật TMĐT số 122/2025/QH15 (hiệu lực 01/7/2026), Điều 3 khoản 1: Hoạt động thương mại điện tử là hoạt động thương mại được thực hiện một phần hoặc toàn bộ bằng phương tiện điện tử.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_002",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Trước Luật Thương mại điện tử 122/2025/QH15, văn bản pháp lý nền tảng quy định khái niệm hoạt động thương mại điện tử tại Việt Nam được nhắc đến trong bài giảng là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Nghị định 52/2013/NĐ-CP"
        },
        {
          "id": "opt2",
          "text": "Nghị định 81/2018/NĐ-CP"
        },
        {
          "id": "opt3",
          "text": "Luật Giao thông đường bộ 2008"
        },
        {
          "id": "opt4",
          "text": "Nghị định 117/2025/NĐ-CP"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Trước Luật TMĐT 122/2025/QH15, khái niệm TMĐT tại Việt Nam được quy định tại Nghị định 52/2013/NĐ-CP.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_003",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Theo Luật Thương mại điện tử số 122/2025/QH15 (có hiệu lực từ 01/7/2026), nghĩa vụ quan trọng nào được đặt ra đối với sàn TMĐT, người livestream và người tiếp thị liên kết?",
      "options": [
        {
          "id": "opt1",
          "text": "Cấm hoàn toàn hoạt động livestream bán hàng tại Việt Nam"
        },
        {
          "id": "opt2",
          "text": "Miễn toàn bộ thuế và phí sàn cho mọi tài khoản mới mở"
        },
        {
          "id": "opt3",
          "text": "Cho phép người bán dùng tài khoản ẩn danh không cần giấy tờ tùy thân"
        },
        {
          "id": "opt4",
          "text": "Sàn phải xác thực người bán; người livestream và người tiếp thị liên kết phải được xác thực danh tính"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Luật TMĐT 122/2025/QH15 quy định sàn phải xác thực người bán, đồng thời người livestream và tiếp thị liên kết phải được xác thực danh tính.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_004",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Khi so sánh giữa kinh doanh truyền thống và bán hàng trên sàn TMĐT (Slide 9), hai tiêu chí nào xuất hiện 'Nhiều' ở sàn TMĐT hơn so với kinh doanh truyền thống?",
      "options": [
        {
          "id": "opt1",
          "text": "Phản hồi (review) của khách hàng và tỷ lệ hoàn đơn hàng"
        },
        {
          "id": "opt2",
          "text": "Vốn đầu tư mặt bằng ban đầu và giới hạn địa lý"
        },
        {
          "id": "opt3",
          "text": "Công nợ kéo dài và chi phí thuê cửa hàng vật lý"
        },
        {
          "id": "opt4",
          "text": "Khả năng trực tiếp thử sản phẩm và giới hạn thời gian mở cửa"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Bảng so sánh Slide 9 chỉ rõ: Sàn TMĐT ít vốn đầu tư mặt bằng, không bị giới hạn địa lý/thời gian nhưng có nhiều phản hồi công khai của khách hàng và phát sinh hoàn đơn hàng.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_005",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Thách thức lớn nhất về mặt vận hành và marketing khi chuyển sang kinh doanh trên sàn TMĐT được nêu ở Slide 9 là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Bắt buộc phải mở ít nhất 5 cửa hàng vật lý trước khi đăng ký sàn"
        },
        {
          "id": "opt2",
          "text": "Không có công cụ trực tuyến để quản lý kho và đơn hàng"
        },
        {
          "id": "opt3",
          "text": "Cạnh tranh cao, khách hàng kỳ vọng dịch vụ nhanh/giá tốt và đòi hỏi kiến thức, kỹ năng kỹ thuật số để vận hành gian hàng"
        },
        {
          "id": "opt4",
          "text": "Không thể mở rộng thị trường ra ngoài phạm vi một quận/huyện"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Cơ hội là mở rộng thị trường, giảm chi phí mặt bằng, tự động hóa; thách thức là cạnh tranh gay gắt, kỳ vọng khách hàng cao và đòi hỏi kỹ năng số.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_006",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Trong ma trận phân loại 9 mô hình TMĐT (Slide 10), hoạt động cá nhân bán hàng cho cá nhân khác trên eBay thuộc mô hình nào?",
      "options": [
        {
          "id": "opt1",
          "text": "B2G (Business to Government)"
        },
        {
          "id": "opt2",
          "text": "B2B (Business to Business)"
        },
        {
          "id": "opt3",
          "text": "G2C (Government to Citizen)"
        },
        {
          "id": "opt4",
          "text": "C2C (Consumer to Consumer)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "eBay là ví dụ điển hình cho mô hình C2C (Người tiêu dùng bán cho Người tiêu dùng).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_007",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Nền tảng Upwork (nơi cá nhân/freelancer cung cấp dịch vụ kỹ năng cho doanh nghiệp) hoặc cá nhân làm khảo sát nhận thù lao cho doanh nghiệp thuộc mô hình TMĐT nào?",
      "options": [
        {
          "id": "opt1",
          "text": "G2B (Government to Business)"
        },
        {
          "id": "opt2",
          "text": "C2G (Consumer to Government)"
        },
        {
          "id": "opt3",
          "text": "C2B (Consumer to Business)"
        },
        {
          "id": "opt4",
          "text": "B2C (Business to Consumer)"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 10 lấy Upwork, SurveyScout, báo giá quảng cáo cá nhân làm ví dụ cho mô hình C2B (Consumer to Business).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_008",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Sàn Alibaba.com chuyên kết nối nhà sản xuất/bán buôn với doanh nghiệp mua sỉ thuộc mô hình TMĐT nào?",
      "options": [
        {
          "id": "opt1",
          "text": "G2G (Government to Government)"
        },
        {
          "id": "opt2",
          "text": "C2G (Citizen to Government)"
        },
        {
          "id": "opt3",
          "text": "B2B (Business to Business)"
        },
        {
          "id": "opt4",
          "text": "C2C (Consumer to Consumer)"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Alibaba.com là ví dụ tiêu biểu của mô hình B2B (Doanh nghiệp bán cho Doanh nghiệp).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_009",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Hệ thống mạng đấu thầu quốc gia (muasamcong.mpi.gov.vn) nơi doanh nghiệp cung cấp hàng hóa, dịch vụ cho cơ quan nhà nước thuộc mô hình nào?",
      "options": [
        {
          "id": "opt1",
          "text": "B2C (Business to Consumer)"
        },
        {
          "id": "opt2",
          "text": "G2C (Government to Citizen)"
        },
        {
          "id": "opt3",
          "text": "B2G (Business to Government)"
        },
        {
          "id": "opt4",
          "text": "C2B (Consumer to Business)"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Doanh nghiệp tham gia đấu thầu cung cấp hàng hóa/dịch vụ cho Nhà nước trên muasamcong.mpi.gov.vn là mô hình B2G.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_010",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Người dân sử dụng ứng dụng VNeID hoặc iHanoi để gửi phản ánh, thực hiện nghĩa vụ/thủ tục với cơ quan nhà nước thuộc mô hình nào trong bảng phân loại Slide 10?",
      "options": [
        {
          "id": "opt1",
          "text": "B2B (Business to Business)"
        },
        {
          "id": "opt2",
          "text": "B2C (Business to Consumer)"
        },
        {
          "id": "opt3",
          "text": "C2C (Consumer to Consumer)"
        },
        {
          "id": "opt4",
          "text": "C2G (Consumer/Citizen to Government)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 10 xếp VNeID, iHanoi, huecity.vn vào nhóm C2G (Công dân tương tác tới Chính phủ).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_011",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Cổng dịch vụ công quốc gia cung cấp dịch vụ công trực tuyến cho công dân (dichvucong.gov.vn) và cho doanh nghiệp lần lượt thuộc hai mô hình nào?",
      "options": [
        {
          "id": "opt1",
          "text": "B2G và C2G"
        },
        {
          "id": "opt2",
          "text": "C2C và C2B"
        },
        {
          "id": "opt3",
          "text": "G2C (Government to Citizen) và G2B (Government to Business)"
        },
        {
          "id": "opt4",
          "text": "B2C và B2B"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Chính phủ cung cấp dịch vụ công cho công dân là G2C, và cho doanh nghiệp là G2B.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_012",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Theo dữ liệu cập nhật eMarketer (02/2025) trên Slide 11, hơn 80% doanh số TMĐT bán lẻ toàn cầu năm 2025 tập trung ở những khu vực/quốc gia nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Úc, New Zealand và Canada"
        },
        {
          "id": "opt2",
          "text": "Trung Quốc, Mỹ và Tây Âu"
        },
        {
          "id": "opt3",
          "text": "Việt Nam, Lào và Campuchia"
        },
        {
          "id": "opt4",
          "text": "Châu Phi, Nam Mỹ và Trung Đông"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Hơn 80% doanh số TMĐT bán lẻ toàn cầu năm 2025 nằm ở 3 cực lớn: Trung Quốc, Mỹ và Tây Âu.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_013",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Theo Slide 12 về thị trường TMĐT Trung Quốc (idea.gov.vn), đặc điểm nổi bật nào về thanh toán số và logistics tại quốc gia này là chính xác?",
      "options": [
        {
          "id": "opt1",
          "text": "90% giao dịch dùng ví điện tử và hệ thống logistics thông minh giúp chi phí logistics TMĐT dưới 5%"
        },
        {
          "id": "opt2",
          "text": "90% giao dịch thanh toán bằng tiền mặt COD và chi phí logistics chiếm 40%"
        },
        {
          "id": "opt3",
          "text": "Quy mô TMĐT Trung Quốc chỉ chiếm dưới 5% giao dịch toàn cầu"
        },
        {
          "id": "opt4",
          "text": "Trung Quốc chưa triển khai bao bì tái chế hay logistics xanh"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Trung Quốc có quy mô >2.160 tỷ USD (>50% giao dịch TMĐT toàn cầu), 90% giao dịch ví điện tử, chi phí logistics TMĐT <5% và tiên phong TMĐT xanh.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_014",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Trong khu vực ASEAN (dữ liệu Slide 13), quốc gia nào dẫn đầu về quy mô thị trường TMĐT với 52 tỷ USD và có các ví điện tử phổ biến như GoPay, ShopeePay, DANA?",
      "options": [
        {
          "id": "opt1",
          "text": "Singapore"
        },
        {
          "id": "opt2",
          "text": "Malaysia"
        },
        {
          "id": "opt3",
          "text": "Thái Lan"
        },
        {
          "id": "opt4",
          "text": "Indonesia"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 13 nêu rõ: Indonesia dẫn đầu ASEAN (52 tỷ USD, 56% dân số mua sắm trực tuyến); Thái Lan 35 tỷ USD; Singapore 10 tỷ USD.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_015",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Theo báo cáo e-Conomy SEA 2025 (Google, Temasek, Bain) trích trên Slide 15, quy mô GMV TMĐT Đông Nam Á khoảng 185 tỷ USD, trong đó hình thức nào chiếm khoảng 25%?",
      "options": [
        {
          "id": "opt1",
          "text": "Video commerce (livestream và video ngắn)"
        },
        {
          "id": "opt2",
          "text": "Đấu giá truyền thống"
        },
        {
          "id": "opt3",
          "text": "Đặt hàng qua điện thoại cố định"
        },
        {
          "id": "opt4",
          "text": "Mua hàng qua email"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 15 nhấn mạnh video commerce (livestream, video ngắn) đã chiếm tới ~25% tổng GMV TMĐT Đông Nam Á (~185 tỷ USD).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_016",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Theo số liệu Cục TMĐT & Kinh tế số (Bộ Công Thương) năm 2024 trên Slide 17, quy mô thị trường TMĐT bán lẻ Việt Nam đạt bao nhiêu và chiếm bao nhiêu % tổng mức bán lẻ?",
      "options": [
        {
          "id": "opt1",
          "text": "10 tỷ USD, giảm 15% so với năm 2023"
        },
        {
          "id": "opt2",
          "text": "25 tỷ USD (tăng 20%), chiếm khoảng 10% tổng mức bán lẻ và 2/3 giá trị nền kinh tế số Việt Nam"
        },
        {
          "id": "opt3",
          "text": "5 tỷ USD, chiếm 1% tổng mức bán lẻ"
        },
        {
          "id": "opt4",
          "text": "100 tỷ USD, chiếm 50% tổng mức bán lẻ"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Năm 2024, TMĐT Việt Nam đạt 25 tỷ USD (+20%), Top 3 ASEAN, Top 10 tốc độ tăng trưởng thế giới, chiếm 10% tổng mức bán lẻ và 2/3 kinh tế số VN.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_017",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Theo số liệu hạ tầng dịch vụ TMĐT Việt Nam năm 2024 (Slide 18), chi phí giao hàng chiếm khoảng bao nhiêu % doanh thu TMĐT và khâu nào chiếm tỷ lệ lớn nhất trong tổng chi phí vận chuyển?",
      "options": [
        {
          "id": "opt1",
          "text": "Chi phí giao hàng chiếm 18%–25% doanh thu TMĐT; giao hàng chặng cuối (last-mile) chiếm tỷ lệ lớn nhất 28% tổng chi phí vận chuyển"
        },
        {
          "id": "opt2",
          "text": "Chi phí giao hàng chiếm 60% doanh thu; vận chuyển đường biển chiếm 90%"
        },
        {
          "id": "opt3",
          "text": "Chi phí giao hàng dưới 2% doanh thu; khâu in hóa đơn chiếm 80% chi phí vận chuyển"
        },
        {
          "id": "opt4",
          "text": "Chi phí giao hàng bằng 0% vì tất cả đơn hàng đều freeship"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 18 nêu rõ: thanh toán không dùng tiền mặt đạt 65%, chi phí giao hàng chiếm 18%–25% doanh thu TMĐT, và giao hàng chặng cuối chiếm lớn nhất (28% tổng chi phí vận chuyển).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_018",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Yếu tố nào sau đây KHÔNG nằm trong 6 tồn tại, thách thức của TMĐT Việt Nam được liệt kê ở Slide 19?",
      "options": [
        {
          "id": "opt1",
          "text": "Thách thức với môi trường và nguồn nhân lực TMĐT còn yếu"
        },
        {
          "id": "opt2",
          "text": "Chi phí logistics cao và khoảng cách phát triển TMĐT giữa các địa phương khá lớn"
        },
        {
          "id": "opt3",
          "text": "Quản lý, giám sát hoạt động TMĐT và hạ tầng cần nâng cấp"
        },
        {
          "id": "opt4",
          "text": "Người tiêu dùng Việt Nam hoàn toàn không sử dụng điện thoại thông minh"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "6 thách thức tại Slide 19 gồm: quản lý/giám sát, chi phí logistics cao, khoảng cách giữa các địa phương, thách thức môi trường, nguồn nhân lực yếu và hạ tầng cần nâng cấp.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_019",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Theo Báo cáo Chỉ số TMĐT Việt Nam (VECOM EBI 2026) trên Slide 29, quy mô TMĐT Việt Nam năm 2025 và tổng doanh số 4 sàn lớn (Shopee, TikTok Shop, Lazada, Tiki) đạt mức nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Quy mô TMĐT 4 tỷ USD; doanh số 4 sàn 40 nghìn tỷ đồng"
        },
        {
          "id": "opt2",
          "text": "Quy mô TMĐT 38,5 tỷ USD (+21%); doanh số 4 sàn ~430 nghìn tỷ đồng (+35%) với 4,2 tỷ bưu gửi"
        },
        {
          "id": "opt3",
          "text": "Quy mô TMĐT 15 tỷ USD; doanh số 4 sàn giảm 10%"
        },
        {
          "id": "opt4",
          "text": "Quy mô TMĐT 100 tỷ USD; tổng số bưu gửi là 10 triệu"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Theo VECOM EBI 2026: quy mô 2025 đạt 38,5 tỷ USD (+21%), 4 sàn đạt ~430 nghìn tỷ đồng (+35%), 4,2 tỷ bưu gửi (+27%), và 58% DN có chi phí hoàn tất đơn & giao chặng cuối dưới 10% doanh thu.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_020",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Dữ liệu Metric Q3/2026 trên Slide 30 cho thấy xu hướng đáng chú ý nào của thị trường sàn TMĐT Việt Nam năm 2026?",
      "options": [
        {
          "id": "opt1",
          "text": "Khách hàng ngừng hoàn toàn việc mua sản phẩm giá trị trên 1 triệu đồng"
        },
        {
          "id": "opt2",
          "text": "Thị trường trở thành cuộc đua của hai sàn lớn Shopee – TikTok Shop (khoảng cách chỉ hơn 1 điểm %), và tỷ trọng sản phẩm trên 1 triệu đồng tăng lên 19%"
        },
        {
          "id": "opt3",
          "text": "Tổng doanh số 4 sàn giảm mạnh 44,5% trong 9 tháng đầu năm 2026"
        },
        {
          "id": "opt4",
          "text": "Các sàn TMĐT nội địa chiếm hơn 90% thị phần toàn quốc"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "9 tháng 2026, 4 sàn đạt ~442 nghìn tỷ (+44,5%), sản phẩm trên 1 triệu tăng từ 14,5% lên 19%, và khoảng cách thị phần Shopee – TikTok Shop thu hẹp còn hơn 1 điểm %.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_021",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Theo quy trình 7 bước cơ bản khi kinh doanh trên sàn TMĐT (Slide 33), thứ tự đúng từ Bước 1 đến Bước 7 là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Dùng công cụ E-Marcomme → Đăng tải SP → Lựa chọn SP → Thấu hiểu KH → Tối ưu trải nghiệm → Đo lường → Tối ưu vận hành"
        },
        {
          "id": "opt2",
          "text": "Thấu hiểu KH → Lựa chọn SP → Đăng tải SP → Tối ưu trải nghiệm KH → Dùng công cụ E-Marcomme tăng doanh thu → Tối ưu vận hành → Đo lường hiệu quả"
        },
        {
          "id": "opt3",
          "text": "Đăng tải SP → Đo lường hiệu quả → Thấu hiểu KH → Lựa chọn SP → Tối ưu vận hành → Dùng công cụ E-Marcomme → Tối ưu trải nghiệm"
        },
        {
          "id": "opt4",
          "text": "Tối ưu vận hành → Thấu hiểu KH → Đăng tải SP → Lựa chọn SP → Đo lường → Tối ưu trải nghiệm → Dùng công cụ E-Marcomme"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "7 bước chuẩn khi kinh doanh trên sàn TMĐT đi từ: 1. Thấu hiểu KH, 2. Lựa chọn SP, 3. Đăng tải SP, 4. Tối ưu trải nghiệm KH, 5. Dùng công cụ E-Marcomme, 6. Tối ưu vận hành, 7. Đo lường hiệu quả.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_022",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Trong Bước 1 (Thấu hiểu khách hàng), bốn cơ sở phân khúc khách hàng kinh điển được nhắc đến là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Paid, Owned, Earned và Shared"
        },
        {
          "id": "opt2",
          "text": "Giá vốn, Phí sàn, Thuế và Lợi nhuận"
        },
        {
          "id": "opt3",
          "text": "Hỏa tốc, Nhanh, Tiết kiệm và Cồng kềnh"
        },
        {
          "id": "opt4",
          "text": "Địa lý, Nhân khẩu học, Tâm lý học và Hành vi"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 36 nêu 4 cơ sở phân khúc khách hàng: Theo cơ sở Địa lý, Nhân khẩu học, Tâm lý học và Hành vi.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_023",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Trong quá trình mua sắm 9 bước của khách hàng trên sàn TMĐT (Slide 39), điều gì xảy ra ngay sau khi khách hàng 'click vào từng sản phẩm, so sánh giá, review, hình ảnh, lượt mua'?",
      "options": [
        {
          "id": "opt1",
          "text": "Khách bắt buộc phải thanh toán ngay lập tức cho sản phẩm đầu tiên bấm vào"
        },
        {
          "id": "opt2",
          "text": "Khách có thể thoát trang nếu không thấy ưu đãi hấp dẫn, hoặc cho vào giỏ hàng để mua ở gian hàng giá tốt/nhiều ưu đãi hơn"
        },
        {
          "id": "opt3",
          "text": "Hệ thống tự động giao hàng mà không cần khách chọn phương thức vận chuyển"
        },
        {
          "id": "opt4",
          "text": "Khách viết đánh giá 5 sao trước khi đặt hàng"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 39 chỉ rõ bước 5–6: khách dễ thoát trang nếu thiếu ưu đãi, hoặc thêm vào giỏ hàng và so sánh gian hàng có giá thấp hơn/nhiều ưu đãi hơn (hoặc chờ đợt sale).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_024",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Yếu tố nào sau đây KHÔNG nằm trong các yếu tố chính quyết định thứ hạng hiển thị sản phẩm khi người dùng tìm kiếm trên Shopee (Slide 40)?",
      "options": [
        {
          "id": "opt1",
          "text": "Chất lượng gian hàng & sản phẩm và yếu tố Shopee Ads"
        },
        {
          "id": "opt2",
          "text": "Tốc độ xử lý đơn hàng & vận chuyển và hoạt động khuyến mãi/ưu đãi"
        },
        {
          "id": "opt3",
          "text": "Mức độ liên quan từ khóa và hiệu suất bán hàng (CR, doanh số)"
        },
        {
          "id": "opt4",
          "text": "Màu sắc của thùng các-tông đóng hàng tại kho người bán"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 40 liệt kê 6 yếu tố xếp hạng tìm kiếm trên Shopee: mức độ liên quan từ khóa, hiệu suất bán hàng (CR, doanh số), chất lượng gian hàng & SP, Shopee Ads, tốc độ xử lý đơn & vận chuyển, khuyến mãi & ưu đãi.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_025",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Số liệu Q3/2026 (Metric) và Q&Me 2026 trên Slide 44 cho thấy sức mạnh của niềm tin và Shop Mall trên Shopee & TikTok Shop như thế nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Shop Mall chiếm 50% tổng số shop nhưng chỉ tạo ra 5% doanh số"
        },
        {
          "id": "opt2",
          "text": "Shop Mall chỉ chiếm 3,54% số lượng shop nhưng tạo ra tới 36,8% doanh số (doanh số mỗi shop Mall gấp ~25 lần shop thường)"
        },
        {
          "id": "opt3",
          "text": "Chỉ có 10% người mua quan tâm đến việc đảm bảo hàng chính hãng"
        },
        {
          "id": "opt4",
          "text": "Doanh số trung bình của Shop Mall thấp hơn shop thường khoảng 10 lần"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 44 chứng minh niềm tin quyết định mua hàng: 3,54% số shop là Mall nhưng tạo 36,8% doanh số (~25 lần shop thường), và 67% người mua muốn được bảo đảm hàng chính hãng.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_026",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Theo EBI 2026 (Slide 44), hai yếu tố hàng đầu mà khách hàng quan tâm nhất khi mua sắm trực tuyến là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Màu logo của shop và tên tài khoản đăng nhập"
        },
        {
          "id": "opt2",
          "text": "Chất lượng sản phẩm (70%) và uy tín người bán (58%)"
        },
        {
          "id": "opt3",
          "text": "Số lượng nhân viên của shop và địa chỉ văn phòng đại diện"
        },
        {
          "id": "opt4",
          "text": "Số năm hoạt động của công ty vận chuyển"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "EBI 2026 chỉ ra hai yếu tố khách quan tâm nhất là chất lượng sản phẩm (70%) và uy tín người bán (58%), bên cạnh chính sách đổi trả bảo hành rõ ràng (47%).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_027",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Trong 6 tín hiệu tạo niềm tin cho shop (Slide 45), tín hiệu nào xuất phát trực tiếp từ góc độ Logistics?",
      "options": [
        {
          "id": "opt1",
          "text": "Giao hàng đúng hẹn và đóng gói cẩn thận"
        },
        {
          "id": "opt2",
          "text": "Chạy quảng cáo banner màu sắc sặc sỡ"
        },
        {
          "id": "opt3",
          "text": "Đặt tên shop thật dài"
        },
        {
          "id": "opt4",
          "text": "Gửi tin nhắn quảng cáo liên tục mỗi giờ"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "6 tín hiệu tạo niềm tin gồm: Nhãn Mall/Shop Yêu thích; Đánh giá thật có ảnh/video; Chính sách đổi trả/bảo hành rõ; Thông tin & giấy tờ chất lượng đầy đủ; Trả lời chat nhanh; và Giao đúng hẹn, đóng gói cẩn thận.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_028",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Khi xác định USP (Unique Selling Proposition – Điểm bán hàng độc nhất) cho sản phẩm (Slide 53), tiêu chí nào sau đây KHÔNG nằm trong 4 câu hỏi cốt lõi?",
      "options": [
        {
          "id": "opt1",
          "text": "Sản phẩm/dịch vụ của bạn có điểm gì đặc biệt?"
        },
        {
          "id": "opt2",
          "text": "Sức mạnh khác biệt này có thể được truyền đạt dễ dàng tới khách hàng không?"
        },
        {
          "id": "opt3",
          "text": "Sản phẩm có bắt buộc phải nhập khẩu từ châu Âu không?"
        },
        {
          "id": "opt4",
          "text": "Điều khác biệt đó đối thủ có chưa và có dễ bị sao chép không?"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "4 câu hỏi xác định USP: đặc biệt gì, có gì đối thủ không có, có dễ bị sao chép không, và có dễ truyền đạt không.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_029",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Trong cơ cấu danh mục sản phẩm của một shop trên sàn TMĐT (Slide 54), tỷ trọng số lượng và vai trò của 3 nhóm sản phẩm (Đầu phễu – Chủ lực – Cuối phễu) là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Đầu phễu (70%, lợi nhuận cao nhất) – Chủ lực (20%) – Cuối phễu (10%, bán lỗ)"
        },
        {
          "id": "opt2",
          "text": "Đầu phễu (50%) – Chủ lực (10%) – Cuối phễu (40%)"
        },
        {
          "id": "opt3",
          "text": "Đầu phễu (10–20%, thu hút khách, lợi nhuận thấp) – Chủ lực (60–70%, doanh thu chính ổn định) – Cuối phễu (10–20%, gia tăng tỷ lệ lợi nhuận cao)"
        },
        {
          "id": "opt4",
          "text": "Shop chỉ nên bán duy nhất 1 nhóm sản phẩm đầu phễu giá 1k"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 54 phân bổ chuẩn: SP đầu phễu 10–20% (deal 1k, 9k, quà tặng để hút traffic), SP chủ lực 60–70% (nguồn doanh thu chính ổn định), SP cuối phễu 10–20% (biên lợi nhuận cao).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_030",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Một shop phụ kiện điện thoại bán cáp sạc giá 9.000đ (lãi rất mỏng) để kéo lượt truy cập và đánh giá, sau đó bán kèm củ sạc nhanh chính hãng 250.000đ và pin dự phòng cao cấp 650.000đ (biên lãi cao). Cáp sạc 9.000đ đóng vai trò là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Sản phẩm hàng đặt trước"
        },
        {
          "id": "opt2",
          "text": "Sản phẩm cuối phễu"
        },
        {
          "id": "opt3",
          "text": "Sản phẩm vi phạm giá ảo"
        },
        {
          "id": "opt4",
          "text": "Sản phẩm đầu phễu"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Cáp sạc deal 9k nhằm thu hút khách hàng vào shop và tạo lượt bán/đánh giá ban đầu chính là sản phẩm đầu phễu.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_031",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Theo Slide 55 về 10 ngành hàng chính trên Shopee, nhóm ngành hàng 'Tiêu dùng nhanh' bao gồm 4 nhóm ngành hàng nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Mẹ & Bé, Sức khỏe & Sắc đẹp, Bách hóa online, Giặt giũ & Chăm sóc nhà cửa"
        },
        {
          "id": "opt2",
          "text": "Thời trang nam, Giày dép nữ, Đồng hồ và Túi ví"
        },
        {
          "id": "opt3",
          "text": "Ô tô, Xe máy, Xe đạp và Phụ tùng"
        },
        {
          "id": "opt4",
          "text": "Điện thoại & Phụ kiện, Máy tính & Laptop, Máy ảnh, Gia dụng"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Ngành hàng Tiêu dùng nhanh (FMCG) trên Shopee gồm 4 nhóm: Mẹ & Bé, Sức khỏe & Sắc đẹp, Bách hóa online, Giặt giũ & Chăm sóc nhà cửa.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_032",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Tiêu chí nào sau đây là tiêu chí TỐT khi lựa chọn sản phẩm bán trên sàn TMĐT (Slide 56), đặc biệt thuận lợi cho vận hành logistics của shop mới?",
      "options": [
        {
          "id": "opt1",
          "text": "Sản phẩm có giá vốn cao hơn giá bán lẻ của đối thủ"
        },
        {
          "id": "opt2",
          "text": "Sản phẩm siêu cồng kềnh, dễ vỡ, có 50 phân loại size và 10 năm khách mới mua lại một lần"
        },
        {
          "id": "opt3",
          "text": "Sản phẩm nhỏ, gọn, nhẹ; ít phân loại size/màu sắc, ít lỗi; vòng đời ngắn (tái tiêu dùng nhanh); có sẵn hàng và giá trung bình dưới 200k"
        },
        {
          "id": "opt4",
          "text": "Sản phẩm không có sẵn hình ảnh, khó quay video và nguồn hàng khan hiếm"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 56 gợi ý các tiêu chí tối ưu cho sàn TMĐT: nhỏ gọn nhẹ (phí ship thấp, ít hư hỏng), ít phân loại (dễ quản lý tồn kho, ít gửi nhầm), tái tiêu dùng nhanh, dễ làm video, giá dễ mua (<200k).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_033",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Trong 6 mô hình kinh doanh chọn nguồn hàng (Slide 57), đặc điểm của mô hình Dropship là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Shop là nhà phân phối độc quyền toàn quốc của một thương hiệu quốc tế"
        },
        {
          "id": "opt2",
          "text": "Shop phải đặt cọc nhập tối thiểu 1 container hàng trước khi đăng bán"
        },
        {
          "id": "opt3",
          "text": "Shop tự mở nhà máy sản xuất hàng loạt và thuê kho lạnh riêng"
        },
        {
          "id": "opt4",
          "text": "Shop không cần nhập hàng tồn kho; khi có đơn, nhà cung cấp trực tiếp đóng gói và giao hàng cho khách nhưng biên lợi nhuận thấp và khó kiểm soát chất lượng/tốc độ giao"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Dropship không cần vốn ôm tồn kho nên phù hợp thử sản phẩm với vốn ít, nhưng biên lợi nhuận thấp, tốc độ giao và kiểm soát chất lượng phụ thuộc nhà cung cấp.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_034",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Theo Slide 59, ba phương pháp định giá sản phẩm cơ bản gồm những phương pháp nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Định giá ngẫu nhiên, định giá theo cảm tính, và định giá bằng 0"
        },
        {
          "id": "opt2",
          "text": "Định giá dựa trên chi phí, định giá dựa trên giá trị khách hàng, và định giá dựa trên cơ sở cạnh tranh"
        },
        {
          "id": "opt3",
          "text": "Định giá theo phí COD, định giá theo số sao quả tạ, và định giá theo giờ livestream"
        },
        {
          "id": "opt4",
          "text": "Định giá theo cân nặng, định giá theo màu sắc, và định giá theo ngày sinh"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "3 phương pháp định giá nền tảng: (1) dựa trên chi phí, (2) dựa trên giá trị khách hàng, (3) dựa trên cơ sở cạnh tranh.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_035",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Trong các tình huống định giá (Slide 59), 'Captive-product pricing' (Định giá sản phẩm bổsung/bắt buộc đi kèm) áp dụng cho trường hợp nào sau đây?",
      "options": [
        {
          "id": "opt1",
          "text": "Định giá cho các phụ kiện tùy chọn có thể mua hoặc không mua"
        },
        {
          "id": "opt2",
          "text": "Giảm giá 50% toàn bộ gian hàng vào ngày lễ"
        },
        {
          "id": "opt3",
          "text": "Định giá cho các sản phẩm bắt buộc phải sử dụng cùng với sản phẩm chính (ví dụ: lưỡi dao cạo cho máy cạo râu, mực in cho máy in)"
        },
        {
          "id": "opt4",
          "text": "Định giá cho các mức chất lượng khác nhau trong cùng một dòng sản phẩm"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Captive-product pricing là định giá các sản phẩm bắt buộc đi kèm để sử dụng với sản phẩm chính; khác với Optional-product pricing (phụ kiện tùy chọn) và Product line pricing (cùng dòng sản phẩm).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_036",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Theo ma trận chiến lược định giá sản phẩm mới (Slide 59), một sản phẩm bình thường được tung ra với 'Giá thấp' kết hợp 'Khuyến mãi nhiều' là chiến lược gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Xâm nhập từ từ"
        },
        {
          "id": "opt2",
          "text": "Hớt váng từ từ"
        },
        {
          "id": "opt3",
          "text": "Xâm nhập chớp nhoáng"
        },
        {
          "id": "opt4",
          "text": "Hớt váng chớp nhoáng"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Ma trận Slide 59: Giá cao + KM nhiều = Hớt váng chớp nhoáng; Giá cao + KM ít = Hớt váng từ từ; Giá thấp + KM nhiều = Xâm nhập chớp nhoáng; Giá thấp + KM ít = Xâm nhập từ từ.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_037",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Một thương hiệu ra mắt sản phẩm công nghệ độc đáo, đặt mức 'Giá cao' nhưng triển khai 'Khuyến mãi ít' vì khách hàng đã sẵn sàng trả giá cao và ít đối thủ. Đây là chiến lược nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Xâm nhập chớp nhoáng"
        },
        {
          "id": "opt2",
          "text": "Hớt váng từ từ"
        },
        {
          "id": "opt3",
          "text": "Xâm nhập từ từ"
        },
        {
          "id": "opt4",
          "text": "Hớt váng chớp nhoáng"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Sản phẩm độc đáo – Giá cao kết hợp Khuyến mãi ít là chiến lược Hớt váng từ từ.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_038",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Theo thông tin cập nhật trên Slide 60, từ ngày 24/04/2026 'Phí thanh toán' trên Shopee được đổi tên thành gì và từ 01/05/2026 áp dụng mức bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "Đổi tên thành 'Phí xử lý giao dịch', áp dụng mức 6% (so với 4,91% trước đó)"
        },
        {
          "id": "opt2",
          "text": "Đổi tên thành 'Phí lưu kho', miễn phí 0%"
        },
        {
          "id": "opt3",
          "text": "Đổi tên thành 'Thuế môn bài', áp dụng mức 20%"
        },
        {
          "id": "opt4",
          "text": "Đổi tên thành 'Phí quảng cáo', áp dụng mức 1%"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 60 cập nhật: từ 24/04/2026 'Phí thanh toán' đổi tên thành 'Phí xử lý giao dịch' và từ 01/05/2026 áp dụng mức 6%.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_039",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Phí cố định và Phí thanh toán (Phí xử lý giao dịch) trên Shopee được áp dụng cho những đơn hàng nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Đơn hàng giao thành công (mục 'Đã giao') hoặc đơn có yêu cầu Trả hàng/Hoàn tiền được chấp nhận 'Hoàn tiền ngay' (trừ lý do Chưa nhận được hàng)"
        },
        {
          "id": "opt2",
          "text": "Chỉ áp dụng cho đơn thanh toán bằng thẻ tín dụng quốc tế, miễn cho đơn COD"
        },
        {
          "id": "opt3",
          "text": "Áp dụng cho cả những đơn khách vừa đặt xong đã bấm hủy trước khi shop xác nhận"
        },
        {
          "id": "opt4",
          "text": "Chỉ áp dụng cho Shopee Mall, shop thường hoàn toàn không phải đóng"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 60–61 nêu rõ phí áp dụng cho đơn giao thành công ('Đã giao') hoặc đơn phát sinh 'Hoàn tiền ngay' (trừ lý do Chưa nhận được hàng), và cấn trừ trực tiếp trước khi chuyển tiền về Số dư TK Shopee.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_040",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Theo Slide 61, Phí cố định Shopee (đã gồm thuế GTGT) được tính trên cơ sở nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Người mua trả trực tiếp khoản phí cố định này cho shipper"
        },
        {
          "id": "opt2",
          "text": "Tính trên tổng giá trị đơn hàng cộng thêm gấp đôi phí vận chuyển"
        },
        {
          "id": "opt3",
          "text": "Tính cố định đồng giá 1% cho tất cả mọi ngành hàng trên sàn"
        },
        {
          "id": "opt4",
          "text": "Tính trên giá trị mỗi sản phẩm theo biểu phí từng ngành hàng, KHÔNG bao gồm chi phí vận chuyển và các chi phí khác"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Phí cố định Shopee thay đổi theo từng ngành hàng (ví dụ Điện tử laptop/điện thoại thấp hơn nhiều so với Thời trang, Sắc đẹp) và không tính trên phí vận chuyển.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_041",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Theo cập nhật trên Slide 66, từ ngày 01/7/2025 Shopee thu thêm 'Phí hạ tầng' ở mức bao nhiêu trên mỗi đơn hàng thành công?",
      "options": [
        {
          "id": "opt1",
          "text": "15.000đ/đơn thành công"
        },
        {
          "id": "opt2",
          "text": "30.000đ/đơn thành công"
        },
        {
          "id": "opt3",
          "text": "3.000đ/đơn thành công"
        },
        {
          "id": "opt4",
          "text": "500đ/đơn thành công"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 66 nêu rõ cập nhật: Phí hạ tầng 3.000đ/đơn thành công (từ 01/7/2025); gói Voucher Xtra ~5,5% với mức trần 50.000đ/sản phẩm.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_042",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Theo Nghị định 117/2025/NĐ-CP (từ 01/7/2025) trình bày trên Slide 67, sàn TMĐT có chức năng thanh toán (như Shopee) khấu trừ và nộp thay thuế đối với hàng hóa của hộ, cá nhân kinh doanh ở mức tổng cộng bao nhiêu % doanh thu?",
      "options": [
        {
          "id": "opt1",
          "text": "5% doanh thu (gồm 3% GTGT + 2% TNCN)"
        },
        {
          "id": "opt2",
          "text": "0,5% doanh thu (chỉ gồm thuế GTGT)"
        },
        {
          "id": "opt3",
          "text": "1,5% doanh thu (gồm 1% thuế GTGT + 0,5% thuế TNCN)"
        },
        {
          "id": "opt4",
          "text": "10% doanh thu (gồm 8% GTGT + 2% TNCN)"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Từ 01/7/2025 (NĐ 117/2025/NĐ-CP), sàn khấu trừ và nộp thay thuế trên mỗi đơn thành công đối với hàng hóa là 1% GTGT + 0,5% TNCN = 1,5% doanh thu.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_043",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Theo cập nhật trên Slide 67 (Nghị định 68/2026, sửa đổi bởi Nghị định 141/2026), từ 01/01/2026 ngưỡng doanh thu không chịu thuế của hộ, cá nhân kinh doanh là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "10 tỷ đồng/năm"
        },
        {
          "id": "opt2",
          "text": "1 tỷ đồng/năm"
        },
        {
          "id": "opt3",
          "text": "50 triệu đồng/năm"
        },
        {
          "id": "opt4",
          "text": "100 triệu đồng/năm"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 67 cập nhật rõ: từ 01/01/2026, ngưỡng doanh thu không chịu thuế của hộ, cá nhân kinh doanh là 1 tỷ đồng/năm (NĐ 68/2026, sửa đổi bởi NĐ 141/2026).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_044",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Khoản thuế 1,5% mà sàn TMĐT khấu trừ theo Nghị định 117/2025/NĐ-CP có nằm trong Phí cố định hoặc Phí xử lý giao dịch mà Shopee thu không?",
      "options": [
        {
          "id": "opt1",
          "text": "Có, thuế 1,5% đã được tính gộp sẵn trong phí hạ tầng 3.000đ/đơn"
        },
        {
          "id": "opt2",
          "text": "Không, khoản thuế này hoàn toàn tách biệt với phí cố định và phí xử lý giao dịch của Shopee"
        },
        {
          "id": "opt3",
          "text": "Có, khi sàn thu thuế 1,5% thì shop được miễn 100% phí cố định"
        },
        {
          "id": "opt4",
          "text": "Không cần quan tâm vì người mua phải đóng trực tiếp tại kho"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 67 nhấn mạnh khoản thuế khấu trừ 1,5% tách biệt hoàn toàn với phí cố định, phí xử lý giao dịch và phí hạ tầng của Shopee, nên người bán phải tính riêng khi định giá.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_045",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Trong biểu phí cố định Shopee (Slide 62–64), nhóm sản phẩm nào thường có tỷ lệ phí cố định thấp nhất (khoảng 1,47% – 1,5%)?",
      "options": [
        {
          "id": "opt1",
          "text": "Laptop, Máy tính bàn, Màn hình, Điện thoại, Máy tính bảng"
        },
        {
          "id": "opt2",
          "text": "Chăm sóc thú cưng và Đồ ăn vặt"
        },
        {
          "id": "opt3",
          "text": "Văn phòng phẩm và Quà tặng"
        },
        {
          "id": "opt4",
          "text": "Sắc đẹp và Thời trang nữ"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Các sản phẩm công nghệ giá trị cao, biên lãi mỏng như Laptop, Điện thoại, Máy tính bảng có phí cố định thấp (~1,47%–1,5%), trong khi Sắc đẹp/Thời trang có mức phí cao hơn nhiều (10%–17%).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_046",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Trong Bước 3 (Đăng tải sản phẩm lên sàn TMĐT, Slide 69), năm yếu tố quan trọng cần chú trọng là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Thuê mặt bằng, tuyển bảo vệ, lắp bảng hiệu, in tờ rơi và phát mẫu"
        },
        {
          "id": "opt2",
          "text": "Đồng nhất quy tắc đăng tải, xây dựng gian hàng chuẩn SEO, tiêu đề sản phẩm, mô tả sản phẩm và hình ảnh/video"
        },
        {
          "id": "opt3",
          "text": "Chỉ cần đặt giá cao gấp đôi rồi giảm giá ảo 50%"
        },
        {
          "id": "opt4",
          "text": "Chỉ cần đăng 1 ảnh mờ và viết tên sản phẩm 2 từ"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 69 nêu 5 nội dung của Bước 3: đồng nhất quy tắc đăng tải, xây dựng gian hàng chuẩn SEO, tiêu đề sản phẩm, mô tả sản phẩm và hình ảnh/video.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_047",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Trong Bước 4 (Tối ưu hóa trải nghiệm khách hàng, Slide 71), năm yếu tố cần tối ưu gồm những gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Tăng phí vận chuyển, kéo dài thời gian giao hàng, tắt tính năng chat"
        },
        {
          "id": "opt2",
          "text": "Chỉ tập trung chạy quảng cáo mà không cần đóng gói cẩn thận"
        },
        {
          "id": "opt3",
          "text": "Xóa toàn bộ đánh giá 1 sao của khách hàng"
        },
        {
          "id": "opt4",
          "text": "Trang trí gian hàng, tối ưu trải nghiệm (giao hàng, phản hồi...), tối ưu bao bì sản phẩm, tối ưu đơn hàng và hàng đặt trước"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "5 nội dung Bước 4: Trang trí gian hàng, Tối ưu trải nghiệm (thời gian giao, phản hồi), Tối ưu bao bì, Tối ưu đơn hàng và quản lý Hàng đặt trước.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_048",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Theo thống kê về trải nghiệm mua sắm của khách hàng trên Slide 72, tỷ lệ khách quay lại mua sắm ở shop có trải nghiệm tích cực so với shop bình thường là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ 1/10 khách quay lại dù trải nghiệm rất tốt"
        },
        {
          "id": "opt2",
          "text": "Trung bình 2/3 khách có trải nghiệm tích cực sẽ quay lại, trong khi chỉ 1/3 đối với shop có trải nghiệm bình thường"
        },
        {
          "id": "opt3",
          "text": "Tỷ lệ quay lại của mọi shop đều giống nhau là 50%"
        },
        {
          "id": "opt4",
          "text": "Shop có trải nghiệm tiêu cực có tỷ lệ quay lại cao gấp đôi shop tích cực"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 72 nêu rõ: 2/3 khách có trải nghiệm tích cực sẽ quay lại mua tiếp, so với chỉ 1/3 ở shop bình thường.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_049",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Vì sao một đánh giá 1 sao trên sàn TMĐT lại gây tổn hại nghiêm trọng cho gian hàng theo kinh nghiệm người bán (Slide 72)?",
      "options": [
        {
          "id": "opt1",
          "text": "Đánh giá trên sàn thường không thể xóa, khách trải nghiệm tiêu cực dễ đánh giá 1–2 sao gấp 5 lần, và theo kinh nghiệm người bán mỗi đánh giá 1 sao có thể làm mất 20 điểm hiển thị (so với +1 điểm cho đánh giá 5 sao)"
        },
        {
          "id": "opt2",
          "text": "Vì đánh giá 1 sao khiến shop bị xóa vĩnh viễn ngay lập tức chỉ sau 1 đơn"
        },
        {
          "id": "opt3",
          "text": "Vì khách hàng không bao giờ đọc các đánh giá tiêu cực"
        },
        {
          "id": "opt4",
          "text": "Vì Shopee tự động tăng giá bán của sản phẩm lên gấp đôi khi có 1 sao"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 72 nhấn mạnh: khách trải nghiệm xấu đánh giá 1–2 sao nhiều gấp 5 lần, review không xóa được, và theo kinh nghiệm người bán 1 đánh giá 1 sao trừ tới 20 điểm hiển thị trong khi 5 sao chỉ cộng 1 điểm.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_050",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Trong Bước 5 (Slide 76), nhóm kênh nào sau đây thuộc 'Marketing ngoài sàn TMĐT (Traffic ngoại sàn)'?",
      "options": [
        {
          "id": "opt1",
          "text": "Zalo, TikTok, Email Marketing, Website, Facebook, Instagram, YouTube"
        },
        {
          "id": "opt2",
          "text": "Combo khuyến mãi, Mua kèm deal sốc, Mã giảm giá của shop trên Shopee"
        },
        {
          "id": "opt3",
          "text": "Phiếu gửi hàng và kho FBS"
        },
        {
          "id": "opt4",
          "text": "Công cụ tăng đơn nội sàn và Gói Freeship Xtra"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Traffic ngoại sàn đến từ các kênh ngoài sàn như Zalo, TikTok, Email, Website, Facebook, Instagram, YouTube kéo khách về gian hàng.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_051",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Trong phân loại đơn vị vận chuyển trên sàn TMĐT (Slide 78), đơn vị nào là đơn vị vận chuyển trực thuộc sàn Shopee?",
      "options": [
        {
          "id": "opt1",
          "text": "SPX Express (Shopee Express)"
        },
        {
          "id": "opt2",
          "text": "Viettel Post"
        },
        {
          "id": "opt3",
          "text": "Vietnam Post"
        },
        {
          "id": "opt4",
          "text": "Ahamove"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 78 phân 3 nhóm: Đơn vị của sàn (SPX Express), Đơn vị độc lập (GHN, Viettel Post, Vietnam Post, J&T...), và Giao nhanh trong ngày (SPX Instant, GrabExpress, Ahamove, Xanh SM...).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_052",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Theo xu hướng thị trường giao nhận TMĐT 2026 trên Slide 78, vì sao các đơn vị vận chuyển độc lập ngày càng phụ thuộc vào sàn và hãng nào đã rút khỏi mảng giao hàng chặng cuối tại Việt Nam?",
      "options": [
        {
          "id": "opt1",
          "text": "Vì khách hàng không còn mua hàng online; Viettel Post đã đóng cửa"
        },
        {
          "id": "opt2",
          "text": "Vì toàn bộ đơn hàng đều do người bán tự chạy xe đi giao"
        },
        {
          "id": "opt3",
          "text": "Vì Shopee + TikTok Shop chiếm ~97% thị phần sàn; Ninja Van đã rút khỏi giao hàng chặng cuối tại Việt Nam"
        },
        {
          "id": "opt4",
          "text": "Vì nhà nước cấm các hãng vận chuyển độc lập hoạt động; GHN đã rút lui"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 78 dẫn nguồn BigSeller (04/2026) và EcomCrew (03/2026): Shopee + TikTok Shop chiếm ~97% thị phần làm các ĐVVC phụ thuộc sàn, và Ninja Van đã rút khỏi giao hàng chặng cuối tại VN.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_053",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Theo câu hỏi Quiz cuối Buổi 3, mô hình xử lý đơn hàng (fulfillment) nào mà Shopee trực tiếp lưu kho, đóng gói và xử lý đơn thay cho người bán?",
      "options": [
        {
          "id": "opt1",
          "text": "Kho Shopee (FBS – Fulfillment by Shopee)"
        },
        {
          "id": "opt2",
          "text": "Shop tự xử lý"
        },
        {
          "id": "opt3",
          "text": "Thuê kho 3PL độc lập"
        },
        {
          "id": "opt4",
          "text": "Dropship"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Kho Shopee (FBS) là mô hình Shopee lưu kho, đóng gói và xử lý đơn thay người bán, giúp giao nhanh và được ưu tiên hiển thị.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_054",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "So sánh 4 mô hình xử lý đơn hàng (Slide 79), mô hình nào phù hợp nhất với doanh nghiệp bán ĐA SÀN (Shopee, TikTok Shop, Lazada, Website) với lượng đơn hàng lớn?",
      "options": [
        {
          "id": "opt1",
          "text": "Dropship"
        },
        {
          "id": "opt2",
          "text": "Chỉ gửi hàng duy nhất vào kho độc quyền của một sàn"
        },
        {
          "id": "opt3",
          "text": "Tự đóng gói thủ công tại phòng trọ"
        },
        {
          "id": "opt4",
          "text": "Thuê kho 3PL (bên thứ ba)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Bảng Slide 79 chỉ rõ: Tự xử lý phù hợp shop mới/ít đơn; FBS phù hợp shop đủ điều kiện/đơn đều trên Shopee; Thuê kho 3PL phù hợp bán đa sàn/đơn lớn; Dropship phù hợp thử sản phẩm/vốn ít.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_055",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Ưu điểm và nhược điểm chính của mô hình 'Shop tự xử lý đơn hàng' so với FBS và 3PL là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Ưu điểm: không cần tồn kho; nhược điểm: không kiểm soát được chất lượng"
        },
        {
          "id": "opt2",
          "text": "Ưu điểm: Shopee chịu mọi chi phí bao bì; nhược điểm: không được bán trên sàn"
        },
        {
          "id": "opt3",
          "text": "Ưu điểm: được Shopee ưu tiên hiển thị tự động như FBS; nhược điểm: phí lưu kho rất cao"
        },
        {
          "id": "opt4",
          "text": "Ưu điểm: chi phí ban đầu thấp và kiểm soát chất lượng đóng gói cao; nhược điểm: tốn công sức và tốc độ giao phụ thuộc hoàn toàn vào shop"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Tự xử lý có chi phí cố định ban đầu thấp và kiểm soát chất lượng cao nhất, nhưng tốn nhân công và dễ quá tải khi đơn tăng đột biến.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_056",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Theo câu hỏi Quiz cuối Buổi 3: 'Đơn hàng trên sàn TMĐT có giá bán 150.000đ, giá vốn 80.000đ thì người bán lãi thực 70.000đ.' Nhận định này Đúng hay Sai?",
      "options": [
        {
          "id": "opt1",
          "text": "Sai, vì người bán thực tế lãi 230.000đ"
        },
        {
          "id": "opt2",
          "text": "Đúng, vì thuế và bao bì đều do khách hàng tự mang tới"
        },
        {
          "id": "opt3",
          "text": "Sai, vì còn phải trừ phí cố định, phí xử lý giao dịch, phí hạ tầng, thuế khấu trừ, bao bì, voucher shop và dự phòng hoàn hàng"
        },
        {
          "id": "opt4",
          "text": "Đúng, vì sàn TMĐT không thu bất kỳ loại phí nào từ người bán"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 80 minh họa rõ: bán 150.000đ, giá vốn 80.000đ, sau khi trừ đủ các loại phí sàn, thuế 1,5%, bao bì, voucher và dự phòng hoàn hàng thì lãi gộp chỉ còn 23.250đ (~15%).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_057",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "HARD",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Dựa trên cấu trúc tính lãi đơn hàng Slide 80: Giá bán 150.000đ, giá vốn 80.000đ, phí cố định 12% (18.000đ), phí xử lý giao dịch 6% (9.000đ), phí hạ tầng 3.000đ, thuế khấu trừ 1,5% (2.250đ), bao bì 3.000đ, voucher shop 10.000đ, dự phòng hoàn hàng 1.500đ. Lãi gộp thực mỗi đơn là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "70.000đ (khoảng 46,7% giá bán)"
        },
        {
          "id": "opt2",
          "text": "10.000đ (khoảng 6,7% giá bán)"
        },
        {
          "id": "opt3",
          "text": "23.250đ (khoảng 15,5% giá bán)"
        },
        {
          "id": "opt4",
          "text": "43.000đ (khoảng 28,7% giá bán)"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "150.000 - (80.000 + 18.000 + 9.000 + 3.000 + 2.250 + 3.000 + 10.000 + 1.500) = 150.000 - 126.750 = 23.250đ.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_058",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "HARD",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Một đơn hàng có giá bán 200.000đ, giá vốn 100.000đ, phí cố định 10%, phí xử lý giao dịch 6%, phí hạ tầng 3.000đ, thuế khấu trừ 1,5%, bao bì 4.000đ, voucher shop 10.000đ, dự phòng hoàn hàng 2.000đ. Lãi gộp thực của đơn hàng này là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "46.000đ"
        },
        {
          "id": "opt2",
          "text": "100.000đ"
        },
        {
          "id": "opt3",
          "text": "32.000đ"
        },
        {
          "id": "opt4",
          "text": "65.000đ"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Phí cố định 20.000 + Phí XLGD 12.000 + Hạ tầng 3.000 + Thuế 3.000 + Bao bì 4.000 + Voucher 10.000 + Dự phòng hoàn 2.000 = 54.000đ. Lãi gộp = 200.000 - 100.000 - 54.000 = 46.000đ.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_059",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "HARD",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Trong bài toán tính lãi đơn hàng Slide 80, khoản 'Dự phòng hoàn hàng (5% × 30.000đ = 1.500đ)' phản ánh ý nghĩa kinh tế gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Chi phí chụp ảnh sản phẩm trước khi đăng lên sàn"
        },
        {
          "id": "opt2",
          "text": "Thuế giá trị gia tăng cố định phải nộp cho nhà nước"
        },
        {
          "id": "opt3",
          "text": "Sàn Shopee thưởng cho người bán 1.500đ trên mỗi đơn hàng"
        },
        {
          "id": "opt4",
          "text": "Nếu tỷ lệ hoàn hàng là 5% và chi phí tổn thất bình quân mỗi đơn hoàn (ship, đóng gói, hao hụt) là 30.000đ thì mỗi đơn bán ra cần trích trước 1.500đ để bù đắp"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Dự phòng hoàn hàng = Tỷ lệ hoàn hàng × Tổn thất trung bình mỗi đơn hoàn, giúp giá bán phản ánh đúng chi phí vận hành thực tế.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_060",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Mẹo quan trọng trong khâu đóng gói hàng hóa trên sàn TMĐT (Slide 82) khuyên người bán nên làm gì để tự bảo vệ khi có khiếu nại thiếu hàng hoặc hư hỏng?",
      "options": [
        {
          "id": "opt1",
          "text": "Chụp ảnh hoặc quay video rõ ràng cả TRƯỚC và SAU khi đóng gói làm bằng chứng xác minh tình trạng hàng và quy cách đóng gói"
        },
        {
          "id": "opt2",
          "text": "Nhờ khách hàng tự quay video tại kho của shop"
        },
        {
          "id": "opt3",
          "text": "Không cần đóng gói chống sốc để tiết kiệm tối đa chi phí băng keo"
        },
        {
          "id": "opt4",
          "text": "Chỉ cần viết tay lời cam kết lên giấy rồi bỏ vào thùng hàng"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 82 hướng dẫn quay/chụp trước khi đóng gói (chứng minh hàng nguyên vẹn đủ số lượng) và sau khi đóng gói (chứng minh đã đóng gói đúng quy chuẩn trước khi giao ĐVVC).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_061",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Theo bảng quy chuẩn đóng gói thực phẩm (Slide 83), hai nhóm thực phẩm nào bắt buộc phải bổ sung 'gel/túi nước đá làm mát và hộp có lớp cách nhiệt'?",
      "options": [
        {
          "id": "opt1",
          "text": "Thực phẩm đông lạnh và thực phẩm ướp lạnh"
        },
        {
          "id": "opt2",
          "text": "Thực phẩm đã nướng và thực phẩm chế biến chín"
        },
        {
          "id": "opt3",
          "text": "Chỉ duy nhất thực phẩm khô đóng hộp"
        },
        {
          "id": "opt4",
          "text": "Tất cả 6 nhóm thực phẩm đều không cần đá gel"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Bảng Slide 83 đánh dấu yêu cầu 'gel/túi nước đá làm mát và hộp có lớp cách nhiệt' cho 2 nhóm: Thực phẩm đông lạnh và Thực phẩm ướp lạnh.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_062",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Theo bảng đóng gói thực phẩm Slide 83, quy cách nào được áp dụng cho TẤT CẢ 6 nhóm thực phẩm (tươi, nướng, chế biến chín, sống, đông lạnh, ướp lạnh)?",
      "options": [
        {
          "id": "opt1",
          "text": "Đóng gói riêng biệt"
        },
        {
          "id": "opt2",
          "text": "Bắt buộc dùng gel đá làm mát cho cả 6 nhóm"
        },
        {
          "id": "opt3",
          "text": "Chỉ dùng túi nilon mỏng không cần hộp"
        },
        {
          "id": "opt4",
          "text": "Không cần dán nhãn cảnh báo cho bất kỳ nhóm nào"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Trong bảng Slide 83, tiêu chí 'Đóng gói riêng biệt' được tích chọn cho cả 6 nhóm thực phẩm.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_063",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Chỉ số NFR (Non-fulfillment Rate – Tỷ lệ đơn hàng không thành công) trên Shopee do lỗi Người bán bao gồm 3 thành phần nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Đơn khách hàng tự hủy vì đổi ý + Đơn giao thành công + Đơn đặt trước"
        },
        {
          "id": "opt2",
          "text": "Đơn bị hủy bởi Người bán + Đơn bị hủy tự động bởi hệ thống + Đơn bị trả hàng/hoàn tiền (do lỗi Người bán)"
        },
        {
          "id": "opt3",
          "text": "Đơn thanh toán COD + Đơn thanh toán ShopeePay + Đơn dùng voucher"
        },
        {
          "id": "opt4",
          "text": "Chỉ tính các đơn bị mất do thiên tai"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 84 nêu công thức: Đơn hàng không thành công do lỗi Người bán = Đơn bị hủy bởi Người bán + Đơn hủy tự động bởi hệ thống (không xử lý/không giao) + Đơn bị trả hàng/hoàn tiền do lỗi shop (lỗi SP, giao sai/thiếu).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_064",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Trong tuần qua, Shop M có tổng 100 đơn hàng: 85 đơn giao thành công, 5 đơn shop tự hủy do hết hàng, 4 đơn hệ thống tự hủy do shop không giao kịp, và 6 đơn bị hoàn tiền do giao sai phân loại. Tỷ lệ NFR của Shop M là bao nhiêu và có bị tính điểm Sao Quả Tạ không?",
      "options": [
        {
          "id": "opt1",
          "text": "NFR = 15% nhưng chỉ khi >60% mới bị phạt Sao Quả Tạ"
        },
        {
          "id": "opt2",
          "text": "NFR = 15% (>10%) và bị tính 1 điểm Sao Quả Tạ"
        },
        {
          "id": "opt3",
          "text": "NFR = 5% (≤10%) và không bị tính điểm Sao Quả Tạ"
        },
        {
          "id": "opt4",
          "text": "NFR = 10% và bị khóa tài khoản vĩnh viễn ngay"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Số đơn không thành công lỗi shop = 5 + 4 + 6 = 15 đơn (<30 đơn), NFR = 15/100 = 15% > 10%. Theo Slide 86, NFR >10% (và <30 đơn) bị phạt 1 điểm Sao Quả Tạ.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_065",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "HARD",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Theo bảng điểm Sao Quả Tạ về xử lý đơn hàng (Slide 86), nếu shop có NFR ≥ 60% và ≥ 30 đơn hàng không thành công thì bị phạt bao nhiêu điểm Sao Quả Tạ?",
      "options": [
        {
          "id": "opt1",
          "text": "2 điểm"
        },
        {
          "id": "opt2",
          "text": "3 điểm"
        },
        {
          "id": "opt3",
          "text": "1 điểm"
        },
        {
          "id": "opt4",
          "text": "4 điểm"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 86 quy định bậc phạt NFR: >10% (1đ); >10% & ≥30 đơn (2đ); ≥60% & <30 đơn (3đ); ≥60% & ≥30 đơn (4đ).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_066",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Theo bảng Sao Quả Tạ (Slide 86), chỉ số LSR (Late Shipment Rate – Tỷ lệ giao hàng trễ) vượt ngưỡng bao nhiêu sẽ bị tính 1 điểm Sao Quả Tạ và khi nào bị tính 2 điểm?",
      "options": [
        {
          "id": "opt1",
          "text": "LSR > 1% bị 1 điểm; LSR > 5% bị 4 điểm"
        },
        {
          "id": "opt2",
          "text": "Giao hàng trễ không bị tính điểm Sao Quả Tạ"
        },
        {
          "id": "opt3",
          "text": "LSR > 10% bị 1 điểm; LSR > 10% và ≥ 30 đơn giao trễ bị 2 điểm"
        },
        {
          "id": "opt4",
          "text": "LSR > 50% mới bị 1 điểm"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 86 nêu rõ: LSR > 10% bị 1 điểm Sao Quả Tạ; LSR > 10% và ≥ 30 đơn giao trễ bị 2 điểm.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_067",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Hành vi nào sau đây trong bảng Sao Quả Tạ (Slide 86–87) dẫn đến mức xử phạt nặng là 'Tài khoản bị tạm khóa/cấm' ngay thay vì chỉ trừ 1–2 điểm?",
      "options": [
        {
          "id": "opt1",
          "text": "Giao kiện hàng rỗng lần đầu, giả mạo tài khoản bán hàng, hoặc thực hiện các giao dịch ngoài Shopee"
        },
        {
          "id": "opt2",
          "text": "Vi phạm đặt tên shop chứa từ khóa nhạy cảm"
        },
        {
          "id": "opt3",
          "text": "Yêu cầu người mua hủy đơn hàng một lần"
        },
        {
          "id": "opt4",
          "text": "LSR đạt 12% với 5 đơn giao trễ"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 86–87 quy định các vi phạm nghiêm trọng dẫn tới tạm khóa/cấm tài khoản gồm: giao kiện hàng rỗng lần đầu, giả mạo tài khoản bán hàng, thực hiện giao dịch ngoài Shopee, tái phạm nghiêm trọng trên Shopee Live.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_068",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Trong nhóm tiêu chí Chăm sóc khách hàng của hệ thống Sao Quả Tạ (Slide 87), hành vi 'Yêu cầu Người mua hủy đơn hàng' hoặc 'Sử dụng từ ngữ khiếm nhã/phản cảm khi phản hồi chat/đánh giá' bị phạt bao nhiêu điểm?",
      "options": [
        {
          "id": "opt1",
          "text": "10 điểm Sao Quả Tạ"
        },
        {
          "id": "opt2",
          "text": "0,5 điểm Sao Quả Tạ"
        },
        {
          "id": "opt3",
          "text": "2 điểm Sao Quả Tạ"
        },
        {
          "id": "opt4",
          "text": "0 điểm (chỉ nhắc nhở nhẹ)"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Cả hai hành vi dùng từ ngữ khiếm nhã/phản cảm và yêu cầu người mua hủy đơn hàng đều bị phạt 2 điểm Sao Quả Tạ.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_069",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Trong nhóm 'Tin nhắn vi phạm' trên Shopee (Slide 85), hành vi nào thuộc loại vi phạm 'Hướng đến các giao dịch bên ngoài Shopee'?",
      "options": [
        {
          "id": "opt1",
          "text": "Cảm ơn khách hàng đã đặt đơn và mời đánh giá đơn hàng"
        },
        {
          "id": "opt2",
          "text": "Thông báo chương trình khuyến mãi đang diễn ra trên Shopee"
        },
        {
          "id": "opt3",
          "text": "Nhắc Người mua về sản phẩm đang nằm trong giỏ hàng"
        },
        {
          "id": "opt4",
          "text": "Hướng dẫn Người mua giao dịch trên website ngoài Shopee, dùng kênh thanh toán không được Shopee đảm bảo, hoặc yêu cầu theo dõi tài khoản MXH khác"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Shopee nghiêm cấm việc điều hướng người mua sang website, kênh thanh toán hoặc mạng xã hội bên ngoài sàn để giao dịch.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_070",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Công thức cốt lõi đo lường doanh thu trên sàn TMĐT ở Bước 7 (Slide 89) là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Doanh thu = NFR × LSR × AOV"
        },
        {
          "id": "opt2",
          "text": "Doanh thu = (Traffic / CR) × AOV"
        },
        {
          "id": "opt3",
          "text": "Doanh thu = Traffic × CR × AOV"
        },
        {
          "id": "opt4",
          "text": "Doanh thu = Traffic + CR + AOV"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 89 nêu công thức nền tảng: Doanh thu = Traffic (lượt truy cập/xem shop) × CR (tỷ lệ chuyển đổi) × AOV (giá trị trung bình mỗi đơn).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_071",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Một gian hàng trên Shopee trong tháng có 10.000 lượt truy cập (Traffic), tỷ lệ chuyển đổi CR = 3% và giá trị trung bình mỗi đơn hàng AOV = 250.000đ. Tổng doanh thu trong tháng của gian hàng là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "75.000.000đ"
        },
        {
          "id": "opt2",
          "text": "30.000.000đ"
        },
        {
          "id": "opt3",
          "text": "7.500.000đ"
        },
        {
          "id": "opt4",
          "text": "250.000.000đ"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Doanh thu = 10.000 × 3% × 250.000 = 300 × 250.000 = 75.000.000đ.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_072",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "HARD",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Nếu một shop muốn tăng doanh thu thêm 50% nhưng ngân sách kéo thêm Traffic không đổi (Traffic giữ nguyên), shop có thể đạt mục tiêu bằng kịch bản nào sau đây?",
      "options": [
        {
          "id": "opt1",
          "text": "Giảm CR xuống 20% và tăng AOV thêm 20%"
        },
        {
          "id": "opt2",
          "text": "Tăng CR thêm 10% và giữ nguyên AOV"
        },
        {
          "id": "opt3",
          "text": "Tăng tỷ lệ chuyển đổi (CR) thêm 25% đồng thời tăng giá trị đơn hàng trung bình (AOV) thêm 20%"
        },
        {
          "id": "opt4",
          "text": "Tăng tỷ lệ hoàn hàng thêm 50%"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Doanh thu mới = Traffic × (1,25 × CR) × (1,20 × AOV) = 1,50 × Doanh thu cũ (tăng đúng 50% mà không cần tăng Traffic).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_073",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Bên cạnh công thức Doanh thu = Traffic × CR × AOV, Slide 89 nhấn mạnh 4 chỉ số vận hành nào cần theo dõi song song?",
      "options": [
        {
          "id": "opt1",
          "text": "Số lượt thích fanpage, số người xem video, số bình luận và số lượt chia sẻ"
        },
        {
          "id": "opt2",
          "text": "Tỷ lệ đơn không thành công (NFR), Tỷ lệ giao hàng trễ (LSR), Tỷ lệ hoàn hàng và Thời gian chuẩn bị hàng"
        },
        {
          "id": "opt3",
          "text": "Số lượng bài đăng blog, số lần livestream, số ảnh bìa và số màu logo"
        },
        {
          "id": "opt4",
          "text": "Lãi suất ngân hàng, tỷ giá ngoại tệ, giá xăng và giá điện"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "4 chỉ số vận hành cốt lõi song hành với doanh thu: NFR, LSR, Tỷ lệ hoàn hàng và Thời gian chuẩn bị hàng.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_074",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Trong hệ thống Sao Quả Tạ (Slide 87), hành vi 'Buff chỉ số ảo' (tạo đơn ảo, đánh giá ảo) bị Shopee xử lý như thế nào?",
      "options": [
        {
          "id": "opt1",
          "text": "3 điểm Sao Quả Tạ/lần tái phạm, giới hạn tài khoản và có thể khóa tài khoản vĩnh viễn"
        },
        {
          "id": "opt2",
          "text": "Chỉ bị nhắc nhở qua tin nhắn và không trừ điểm"
        },
        {
          "id": "opt3",
          "text": "Chỉ bị trừ 0,5 điểm cho lần thứ 10 tái phạm"
        },
        {
          "id": "opt4",
          "text": "Được cộng thêm điểm hiển thị trên trang chủ"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Buff chỉ số ảo là hành vi cạnh tranh không lành mạnh, bị phạt 3 điểm/lần tái phạm, giới hạn tài khoản hoặc khóa tài khoản vĩnh viễn.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_075",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Theo Slide 86, hành vi 'Vi phạm đặt tên Shop' (chứa từ ngữ thô tục, chứa tên nền tảng Shopee, hoặc tự gắn từ khóa 'official store/flagship' không hợp lệ) bị phạt bao nhiêu điểm Sao Quả Tạ?",
      "options": [
        {
          "id": "opt1",
          "text": "5 điểm Sao Quả Tạ"
        },
        {
          "id": "opt2",
          "text": "Chỉ bị phạt nếu bán hàng điện tử"
        },
        {
          "id": "opt3",
          "text": "2 điểm Sao Quả Tạ"
        },
        {
          "id": "opt4",
          "text": "0 điểm"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 86 quy định vi phạm đặt tên Shop bị phạt 2 điểm Sao Quả Tạ.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_076",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Theo Slide 86, hành vi 'Sử dụng địa chỉ trả hàng giả' thuộc nhóm vi phạm nào và bị phạt bao nhiêu điểm Sao Quả Tạ?",
      "options": [
        {
          "id": "opt1",
          "text": "Nhóm Lừa đảo – bị phạt 2 điểm Sao Quả Tạ"
        },
        {
          "id": "opt2",
          "text": "Nhóm Chăm sóc khách hàng – bị phạt 1 điểm"
        },
        {
          "id": "opt3",
          "text": "Nhóm Xử lý đơn hàng – bị phạt 4 điểm"
        },
        {
          "id": "opt4",
          "text": "Không bị xem là hành vi vi phạm"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Trong nhóm Lừa đảo (Slide 86): Sử dụng địa chỉ trả hàng giả bị phạt 2 điểm; Giao kiện hàng rỗng lần đầu bị tạm khóa tài khoản.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_077",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Trong nhóm 'Cạnh tranh không lành mạnh' trên Slide 87, hành vi 'Crawling và/hoặc scraping' có nghĩa là gì và hình thức xử lý của Shopee là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Giao hàng chậm do mưa bão – hình thức xử lý là Miễn phạt"
        },
        {
          "id": "opt2",
          "text": "Bán hàng theo combo – hình thức xử lý là Thưởng điểm hiển thị"
        },
        {
          "id": "opt3",
          "text": "Quét/trích xuất/đánh cắp dữ liệu trái phép – hình thức xử lý là Hạn chế tài khoản"
        },
        {
          "id": "opt4",
          "text": "Đăng video giới thiệu sản phẩm – hình thức xử lý là Cấp nhãn Mall"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Crawling/scraping là hành vi quét, trích xuất dữ liệu trái phép trên sàn, bị xử lý bằng biện pháp Hạn chế tài khoản.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_078",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Theo Slide 65, các Shop tham gia Gói Freeship Xtra và/hoặc Freeship Xtra Plus hoặc/và Voucher Xtra được hưởng chính sách gì liên quan đến Phí Cố Định?",
      "options": [
        {
          "id": "opt1",
          "text": "Được Shopee hỗ trợ 100% giá vốn nhập hàng"
        },
        {
          "id": "opt2",
          "text": "Được miễn toàn bộ thuế GTGT và TNCN của nhà nước"
        },
        {
          "id": "opt3",
          "text": "Được miễn toàn bộ Phí Cố Định trong suốt thời gian tham gia chương trình (thay vào đó trả Phí dịch vụ của gói)"
        },
        {
          "id": "opt4",
          "text": "Phải đóng gấp đôi Phí Cố Định"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 65 lưu ý: các shop tham gia gói Freeship Xtra / Freeship Xtra Plus / Voucher Xtra được miễn Phí Cố Định trong thời gian tham gia chương trình (và chịu phí dịch vụ của gói theo Slide 66).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_079",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Theo cập nhật trên Slide 66, gói Voucher Xtra trên Shopee có mức phí dịch vụ tham khảo và mức trần trên mỗi sản phẩm là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "Khoảng 20%, không có mức trần"
        },
        {
          "id": "opt2",
          "text": "Cố định 100.000đ cho mọi sản phẩm bất kể giá bán"
        },
        {
          "id": "opt3",
          "text": "Khoảng 5,5%, trần tối đa 50.000đ/sản phẩm"
        },
        {
          "id": "opt4",
          "text": "Khoảng 0,5%, trần tối đa 5.000đ/sản phẩm"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 66 ghi chú cập nhật: Voucher Xtra ~5,5%, trần 50.000đ/sản phẩm.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_080",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Một sản phẩm điện tử giá 2.000.000đ thuộc shop tham gia gói Voucher Xtra (phí 5,5%, trần tối đa 50.000đ/sản phẩm). Phí dịch vụ Voucher Xtra mà shop phải trả cho sản phẩm này là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "5.500đ"
        },
        {
          "id": "opt2",
          "text": "50.000đ (do chạm mức trần tối đa 50.000đ/sản phẩm)"
        },
        {
          "id": "opt3",
          "text": "110.000đ"
        },
        {
          "id": "opt4",
          "text": "200.000đ"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "5,5% × 2.000.000đ = 110.000đ, nhưng vì có mức trần tối đa 50.000đ/sản phẩm nên shop chỉ bị thu 50.000đ.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_081",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Theo Slide 57, bốn nguồn hàng chính để người bán tìm kiếm nhà cung cấp sản phẩm khi kinh doanh trên sàn TMĐT gồm những nguồn nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ có duy nhất nguồn hàng từ chợ đêm địa phương"
        },
        {
          "id": "opt2",
          "text": "Mua lại sản phẩm từ các shop bán lẻ giá cao trên cùng sàn Shopee"
        },
        {
          "id": "opt3",
          "text": "Website/xưởng tại Việt Nam, website/xưởng nước ngoài (Trung Quốc), nhập hàng trực tiếp từ Trung Quốc, và thương hiệu/đại lý chính hãng (NPP)"
        },
        {
          "id": "opt4",
          "text": "Chỉ được phép tự sản xuất tại nhà"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 57 liệt kê 4 nguồn hàng chính: xưởng/website VN, xưởng/website nước ngoài (TQ), nhập trực tiếp từ TQ, và thương hiệu/đại lý chính hãng (NPP).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_082",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Trong 6 mô hình kinh doanh chọn nguồn hàng (Slide 57), 'Mô hình bán hàng Order' khác với 'Tự nhập hàng có sẵn' ở điểm nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Bán hàng Order giao nhanh trong 2 giờ nội thành hơn cả hàng có sẵn"
        },
        {
          "id": "opt2",
          "text": "Tự nhập hàng có sẵn không cần vốn ban đầu"
        },
        {
          "id": "opt3",
          "text": "Bán hàng Order yêu cầu phải đầu tư nhà máy sản xuất riêng"
        },
        {
          "id": "opt4",
          "text": "Bán hàng Order là nhận đơn của khách rồi mới đặt nhập hàng (hàng đặt trước), ít rủi ro tồn kho nhưng thời gian giao hàng lâu hơn hàng có sẵn"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Mô hình Order giảm vốn tồn kho ban đầu nhưng thời gian giao kéo dài (thường phải đặt trạng thái hàng đặt trước), ảnh hưởng trải nghiệm và tỷ lệ chuyển đổi.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_083",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Trong các tình huống định giá (Slide 59), việc một thương hiệu mỹ phẩm bán cùng dòng kem dưỡng ẩm với 3 mức dung tích 30ml (199k), 50ml (299k), 100ml (499k) là ví dụ của kỹ thuật định giá nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Captive-product pricing (Định giá sản phẩm bổ sung bắt buộc)"
        },
        {
          "id": "opt2",
          "text": "Định giá đấu thầu chính phủ"
        },
        {
          "id": "opt3",
          "text": "Product line pricing (Định giá dòng sản phẩm)"
        },
        {
          "id": "opt4",
          "text": "Định giá phá giá"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Product line pricing là đặt các bậc giá khác nhau cho các phiên bản/quy cách trong cùng một dòng sản phẩm.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_084",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Việc một cửa hàng bán máy ảnh định giá riêng cho chân máy (tripod) và túi đựng chống sốc bán kèm tùy nhu cầu khách hàng là ví dụ của kỹ thuật định giá nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Optional-product pricing (Định giá sản phẩm tự chọn)"
        },
        {
          "id": "opt2",
          "text": "Captive-product pricing (Định giá sản phẩm bắt buộc đi kèm)"
        },
        {
          "id": "opt3",
          "text": "Hớt váng chớp nhoáng"
        },
        {
          "id": "opt4",
          "text": "Xâm nhập từ từ"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Optional-product pricing là định giá các sản phẩm tùy chọn hoặc phụ kiện bán kèm sản phẩm chính (khách có thể chọn mua thêm hoặc không).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_085",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Theo Slide 13, quốc gia ASEAN nào có quy mô TMĐT 35 tỷ USD (+14%), 60% dân số mua sắm trực tuyến và 30% giao dịch xuyên biên giới?",
      "options": [
        {
          "id": "opt1",
          "text": "Indonesia"
        },
        {
          "id": "opt2",
          "text": "Brunei"
        },
        {
          "id": "opt3",
          "text": "Singapore"
        },
        {
          "id": "opt4",
          "text": "Thái Lan"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 13 ghi nhận Thái Lan đạt 35 tỷ USD (+14%), 60% dân số mua sắm trực tuyến, 30% giao dịch xuyên biên giới và phát triển mạnh kho logistics biên giới.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_086",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Đặc trưng nổi bật của thị trường TMĐT Singapore (Slide 13) là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Quy mô lớn nhất ASEAN (52 tỷ USD)"
        },
        {
          "id": "opt2",
          "text": "Người tiêu dùng chỉ mua hàng sản xuất thủ công trong nước"
        },
        {
          "id": "opt3",
          "text": "Quy mô nhỏ (10 tỷ USD) nhưng tỷ lệ thâm nhập cao và người tiêu dùng ưa chuộng hàng quốc tế"
        },
        {
          "id": "opt4",
          "text": "Không có sự hiện diện của Shopee và Lazada"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Singapore có quy mô 10 tỷ USD (nhỏ do dân số ít), nhưng độ thâm nhập cao và người tiêu dùng rất chuộng hàng quốc tế.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_087",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Theo Slide 18, tỷ lệ số lượng đơn hàng thanh toán không dùng tiền mặt (TTKDTM) trong TMĐT Việt Nam năm 2024 đạt mức bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "10%"
        },
        {
          "id": "opt2",
          "text": "65%"
        },
        {
          "id": "opt3",
          "text": "25%"
        },
        {
          "id": "opt4",
          "text": "99%"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Hạ tầng dịch vụ TMĐT Việt Nam 2024 ghi nhận 65% số lượng đơn hàng thanh toán không dùng tiền mặt.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_088",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Trong Slide 29, vì sao số liệu quy mô TMĐT Việt Nam của VECOM (38,5 tỷ USD năm 2025) cao hơn số liệu công bố của Cục TMĐT & KTS (Bộ Công Thương)?",
      "options": [
        {
          "id": "opt1",
          "text": "Vì hai cơ quan dùng đơn vị tiền tệ khác nhau mà không quy đổi"
        },
        {
          "id": "opt2",
          "text": "Vì VECOM tính theo phạm vi rộng hơn so với phạm vi TMĐT bán lẻ hàng hóa của Cục TMĐT & KTS"
        },
        {
          "id": "opt3",
          "text": "Vì VECOM tính gộp cả doanh số của thị trường Trung Quốc"
        },
        {
          "id": "opt4",
          "text": "Vì Cục TMĐT & KTS không tính doanh số của Shopee"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 29 giải thích rõ: Số liệu của VECOM tính trên phạm vi rộng hơn nên cao hơn số liệu của Cục TMĐT & KTS; khi đọc báo cáo cần so sánh xu hướng, không cộng dồn tùy tiện giữa các nguồn.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_089",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Khi phân tích đối thủ cạnh tranh trên sàn Shopee (Slide 52), người bán có thể sử dụng các công cụ hỗ trợ phân tích dữ liệu nào được gợi ý trong bài giảng?",
      "options": [
        {
          "id": "opt1",
          "text": "Phần mềm vẽ kỹ thuật AutoCAD"
        },
        {
          "id": "opt2",
          "text": "Microsoft Paint và Notepad"
        },
        {
          "id": "opt3",
          "text": "Chỉ dựa vào phỏng đoán cá nhân không cần công cụ"
        },
        {
          "id": "opt4",
          "text": "Metric.vn và Atosa (kết hợp học liệu Shopee Uni)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 52 giới thiệu các nguồn/công cụ thực tế như Metric.vn (phân tích theo link shop, thị trường), Atosa và Shopee Uni.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_090",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Một shop mới mở trên Shopee quyết định bán 20 sản phẩm khác nhau. Theo tỷ lệ cơ cấu danh mục gợi ý ở Slide 54, shop nên bố trí khoảng bao nhiêu sản phẩm chủ lực?",
      "options": [
        {
          "id": "opt1",
          "text": "Toàn bộ 20 sản phẩm đều là hàng deal 1k bán lỗ"
        },
        {
          "id": "opt2",
          "text": "Khoảng 2 sản phẩm (10%)"
        },
        {
          "id": "opt3",
          "text": "Khoảng 12 đến 14 sản phẩm (60%–70%)"
        },
        {
          "id": "opt4",
          "text": "Khoảng 4 sản phẩm (20%)"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "60%–70% của 20 sản phẩm là 12–14 sản phẩm chủ lực; còn lại 2–4 sản phẩm đầu phễu (10–20%) và 2–4 sản phẩm cuối phễu (10–20%).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_091",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Trong Slide 78, các đơn vị vận chuyển nào thuộc nhóm 'Giao nhanh trong ngày (hỏa tốc nội thành)'?",
      "options": [
        {
          "id": "opt1",
          "text": "Vietnam Post Tiết kiệm và vận tải biển"
        },
        {
          "id": "opt2",
          "text": "Các hãng tàu container quốc tế"
        },
        {
          "id": "opt3",
          "text": "Vận tải đường sắt Bắc – Nam"
        },
        {
          "id": "opt4",
          "text": "SPX Instant, GrabExpress, Ahamove, Xanh SM"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 78 nêu nhóm giao nhanh trong ngày gồm: SPX Instant, GrabExpress, Ahamove, Xanh SM...",
      "points": 1
    },
    {
      "id": "q_emarc_b3_092",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Trong hệ thống quản lý chất lượng nội dung Shopee (Slide 85), tin nhắn nào sau đây bị xếp vào loại vi phạm 'Nội dung chất lượng thấp'?",
      "options": [
        {
          "id": "opt1",
          "text": "Tin nhắn nhắc khách về sản phẩm còn trong giỏ hàng"
        },
        {
          "id": "opt2",
          "text": "Tin nhắn thông báo chương trình khuyến mãi sắp diễn ra của shop"
        },
        {
          "id": "opt3",
          "text": "Tin nhắn mời khách đánh giá đơn hàng đã mua một cách lịch sự"
        },
        {
          "id": "opt4",
          "text": "Tin nhắn hướng dẫn người nhận không chặn Người bán, sai chính tả/ngữ pháp quá mức hoặc dùng quá nhiều biểu tượng cảm xúc"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 85 liệt kê tin nhắn chất lượng thấp gồm: nội dung không liên quan khuyến mãi/nhắc giỏ hàng/mời đánh giá, hướng dẫn người nhận không chặn shop, sai ngữ pháp/chính tả quá mức, lạm dụng emoji.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_093",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Tại sao tiêu chí 'Sản phẩm có ít phân loại, size số, màu sắc' lại được khuyến nghị cho người mới bắt đầu kinh doanh trên sàn TMĐT?",
      "options": [
        {
          "id": "opt1",
          "text": "Vì khách hàng không thích sản phẩm có màu sắc"
        },
        {
          "id": "opt2",
          "text": "Giúp giảm tồn kho bị chôn vốn theo từng size lẻ, giảm sai sót khi nhặt/đóng hàng và hạn chế tỷ lệ đổi trả do chọn nhầm size"
        },
        {
          "id": "opt3",
          "text": "Vì sản phẩm ít phân loại luôn được miễn thuế 1,5%"
        },
        {
          "id": "opt4",
          "text": "Vì Shopee cấm đăng sản phẩm có từ 2 phân loại trở lên"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Ít phân loại SKU giúp giảm vốn tồn kho, đóng gói nhanh hơn, ít giao sai phân loại (giảm NFR) và ít yêu cầu đổi trả.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_094",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "HARD",
      "bloomLevel": "ANALYZE",
      "cloCode": "CLO2",
      "content": "Một shop bán áo thun giá 120.000đ trên Shopee (phí cố định 13,5%, phí xử lý giao dịch 6%, phí hạ tầng 3.000đ, thuế 1,5%, bao bì 3.000đ). Tổng các khoản phí sàn, thuế và bao bì (chưa tính giá vốn, voucher, hoàn hàng) chiếm bao nhiêu tiền trên mỗi đơn?",
      "options": [
        {
          "id": "opt1",
          "text": "6.000đ (tương đương 5% giá bán)"
        },
        {
          "id": "opt2",
          "text": "31.200đ (tương đương 26% giá bán)"
        },
        {
          "id": "opt3",
          "text": "25.200đ (tương đương 21% giá bán)"
        },
        {
          "id": "opt4",
          "text": "18.000đ (tương đương 15% giá bán)"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Phí theo % = (13,5% + 6% + 1,5%) = 21% × 120.000 = 25.200đ. Cộng thêm phí hạ tầng 3.000đ + bao bì 3.000đ = 31.200đ (26% giá bán).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_095",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Trong Slide 62 cập nhật từ 23/05/2026, xu hướng thay đổi Phí Cố Định trên Shopee giữa các nhóm ngành hàng diễn ra như thế nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Phí cố định Shopee không bao giờ thay đổi từ năm 2020 đến 2026"
        },
        {
          "id": "opt2",
          "text": "Shopee tăng phí cố định ở nhiều ngành như Sắc đẹp (14% → 17%), Thời trang (12,5–13,5% → 13,5–16,5%), trong khi một số ngành thiết yếu giảm ~1 điểm %"
        },
        {
          "id": "opt3",
          "text": "Shopee giảm phí cố định về 0% cho toàn bộ ngành Thời trang và Sắc đẹp"
        },
        {
          "id": "opt4",
          "text": "Shopee bỏ hoàn toàn phí cố định và chỉ thu 1.000đ mỗi tháng"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 62 cập nhật rõ xu hướng tăng phí ở các ngành biên cao (Sắc đẹp, Thời trang) và giảm nhẹ ~1 điểm % ở một số ngành thiết yếu; người bán phải thường xuyên kiểm tra Kênh Người Bán.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_096",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Trong mô hình phân loại TMĐT Slide 10, giao dịch giữa hai cơ quan chính phủ hoặc hai chính phủ quốc gia với nhau (ví dụ hợp tác mua sắm quốc phòng, chia sẻ dữ liệu liên ngành) thuộc mô hình nào?",
      "options": [
        {
          "id": "opt1",
          "text": "B2G (Business to Government)"
        },
        {
          "id": "opt2",
          "text": "G2C (Government to Citizen)"
        },
        {
          "id": "opt3",
          "text": "C2C (Consumer to Consumer)"
        },
        {
          "id": "opt4",
          "text": "G2G (Government to Government)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Chính phủ với Chính phủ là mô hình G2G (Government to Government).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_097",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Vì sao trong bảng so sánh Slide 9, mục 'Công nợ' ở kinh doanh truyền thống được đánh dấu 'Nhiều' còn trên sàn TMĐT là 'Ít hoặc không có'?",
      "options": [
        {
          "id": "opt1",
          "text": "Vì trên sàn TMĐT khách thanh toán ngay (trước hoặc COD) và sàn đối soát tự động chuyển tiền về ví shop sau khi giao thành công, hạn chế tình trạng nợ gối đầu kéo dài"
        },
        {
          "id": "opt2",
          "text": "Vì cửa hàng truyền thống không bao giờ cho đại lý nợ tiền hàng"
        },
        {
          "id": "opt3",
          "text": "Vì bán trên sàn TMĐT không cần nhận tiền từ khách hàng"
        },
        {
          "id": "opt4",
          "text": "Vì sàn TMĐT cho phép khách hàng mua chịu trả dần trong 5 năm không lãi suất"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Cơ chế thanh toán trung gian của sàn TMĐT giúp dòng tiền minh bạch, tự động đối soát theo từng đơn hàng thành công thay vì công nợ kéo dài.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_098",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "ANALYZE",
      "cloCode": "CLO2",
      "content": "Theo Slide 84, 'Đơn hàng thành công' dùng để làm mẫu số tính chỉ số NFR hàng tuần trên Shopee được định nghĩa như thế nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ tính các đơn có giá trị trên 1 triệu đồng"
        },
        {
          "id": "opt2",
          "text": "Là đơn tạo trong tuần trước (từ T2 đến CN), đã giao cho đơn vị vận chuyển và không bị hủy/không bị hoàn trả"
        },
        {
          "id": "opt3",
          "text": "Là các đơn tạo trong vòng 1 năm qua kể cả đơn đã hủy"
        },
        {
          "id": "opt4",
          "text": "Là tất cả các đơn khách vừa thêm vào giỏ hàng nhưng chưa đặt"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 84 lưu ý: Đơn hàng thành công là đơn tạo trong tuần trước (từ T2–CN), đã giao cho đơn vị vận chuyển và không bị hủy/bị hoàn trả.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_099",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Shop K bị đánh giá 1 sao vì khách nhận hàng bị vỡ do đóng gói sơ sài. Nếu áp dụng đúng bài học về trải nghiệm khách hàng (Slide 71–72) và đóng gói (Slide 82), Shop K cần làm gì ngay cho các đơn tiếp theo?",
      "options": [
        {
          "id": "opt1",
          "text": "Cải tiến bao bì (bọc xốp bong bóng, hộp các-tông, chất độn, dán nhãn hàng dễ vỡ), quay video trước/sau đóng gói và chủ động phản hồi hỗ trợ đổi/hoàn minh bạch"
        },
        {
          "id": "opt2",
          "text": "Dùng địa chỉ trả hàng giả để không phải nhận hàng hoàn"
        },
        {
          "id": "opt3",
          "text": "Nhắn tin dùng lời lẽ gay gắt yêu cầu khách xóa đánh giá"
        },
        {
          "id": "opt4",
          "text": "Tạo 50 đơn hàng ảo để kéo điểm đánh giá lên"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Nâng cấp quy chuẩn đóng gói, quay video bằng chứng và CSKH tận tâm là giải pháp bền vững; các hành vi buff ảo, xúc phạm khách hay dùng địa chỉ giả đều vi phạm nặng Sao Quả Tạ.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_100",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Một shop có 4.000 lượt truy cập/tuần, CR = 2,5%, AOV = 160.000đ. Nhờ tối ưu hình ảnh và thêm voucher freeship, CR tăng lên 3,5% (Traffic và AOV không đổi). Doanh thu hàng tuần của shop tăng thêm bao nhiêu tiền?",
      "options": [
        {
          "id": "opt1",
          "text": "Tăng thêm 1.600.000đ"
        },
        {
          "id": "opt2",
          "text": "Tăng thêm 10.000.000đ"
        },
        {
          "id": "opt3",
          "text": "Tăng thêm 6.400.000đ (từ 16.000.000đ lên 22.400.000đ)"
        },
        {
          "id": "opt4",
          "text": "Không thay đổi vì Traffic không tăng"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Doanh thu cũ = 4.000 × 2,5% × 160.000 = 16.000.000đ. Doanh thu mới = 4.000 × 3,5% × 160.000 = 22.400.000đ. Tăng thêm 6.400.000đ.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_101",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Trong Slide 10, giao dịch một công ty bán lẻ điện tử như Thế Giới Di Động hoặc gian hàng doanh nghiệp trên Shopee bán sản phẩm cho người tiêu dùng cá nhân thuộc mô hình nào?",
      "options": [
        {
          "id": "opt1",
          "text": "B2B (Business to Business)"
        },
        {
          "id": "opt2",
          "text": "C2C (Consumer to Consumer)"
        },
        {
          "id": "opt3",
          "text": "G2B (Government to Business)"
        },
        {
          "id": "opt4",
          "text": "B2C (Business to Consumer)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Doanh nghiệp bán hàng trực tiếp cho người tiêu dùng cá nhân (Amazon, Shopee, thegioididong.com) là mô hình B2C.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_102",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Điểm mạnh nổi bật của kinh doanh truyền thống so với sàn TMĐT trong bảng so sánh Slide 9 là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Tự động có hàng nghìn đánh giá trực tuyến từ khách toàn quốc"
        },
        {
          "id": "opt2",
          "text": "Chi phí mặt bằng và vốn đầu tư ban đầu luôn bằng 0"
        },
        {
          "id": "opt3",
          "text": "Khách hàng được trực tiếp thử sản phẩm và nhận tư vấn trực tiếp tại chỗ, đồng thời ít phát sinh hoàn đơn hàng"
        },
        {
          "id": "opt4",
          "text": "Không bị giới hạn về địa lý và thời gian mở cửa"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Kinh doanh truyền thống mạnh ở trải nghiệm thử hàng trực tiếp, tư vấn trực diện và ít hoàn đơn, nhưng tốn vốn mặt bằng và bị giới hạn không gian – thời gian.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_103",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Theo Slide 12, các nền tảng số lớn thống trị thị trường TMĐT Trung Quốc gồm những cái tên nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Tiki, Sendo và Chợ Tốt"
        },
        {
          "id": "opt2",
          "text": "Alibaba (Taobao, Tmall), JD.com, Pinduoduo và Douyin"
        },
        {
          "id": "opt3",
          "text": "VNeID và iHanoi"
        },
        {
          "id": "opt4",
          "text": "eBay, Etsy và Craigslist"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 12 liệt kê các nền tảng số lớn của Trung Quốc: Alibaba (Taobao, Tmall), JD.com, Pinduoduo, Douyin.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_104",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Xu thế 'TMĐT xanh' tại thị trường Trung Quốc được nhắc đến trên Slide 12 thể hiện qua hành động cụ thể nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Bắt buộc dùng 5 lớp túi nilon khó phân hủy cho mỗi kiện hàng"
        },
        {
          "id": "opt2",
          "text": "Chỉ bán các sản phẩm có màu xanh lá cây"
        },
        {
          "id": "opt3",
          "text": "Cấm hoàn toàn việc giao hàng bằng xe điện"
        },
        {
          "id": "opt4",
          "text": "Các sàn TMĐT lớn triển khai bao bì tái chế và hệ thống logistics xanh"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "TMĐT xanh hướng đến giảm tác động môi trường thông qua bao bì tái chế và giải pháp logistics xanh.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_105",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Theo Slide 18, 'Cơ sở dữ liệu TMĐT dùngchung' của Việt Nam năm 2024 đã đạt kết quả gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Đã bị ngừng hoạt động từ năm 2023"
        },
        {
          "id": "opt2",
          "text": "Chỉ dùng nội bộ cho một sàn TMĐT duy nhất"
        },
        {
          "id": "opt3",
          "text": "Chưa từng được xây dựng và chỉ lưu trên sổ giấy"
        },
        {
          "id": "opt4",
          "text": "Đã thực hiện kết nối, chia sẻ cơ sở dữ liệu với Thuế, Hải quan, các Bộ, ngành và địa phương"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 18 cho biết Việt Nam đã kết nối, chia sẻ CSDL TMĐT dùng chung với Thuế, Hải quan, các Bộ, ngành và địa phương.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_106",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Theo Báo cáo EBI 2026 (Slide 29), có bao nhiêu % doanh nghiệp tại Việt Nam kiểm soát được chi phí hoàn tất đơn hàng và giao hàng chặng cuối ở mức dưới 10% doanh thu TMĐT?",
      "options": [
        {
          "id": "opt1",
          "text": "58% doanh nghiệp"
        },
        {
          "id": "opt2",
          "text": "5% doanh nghiệp"
        },
        {
          "id": "opt3",
          "text": "12% doanh nghiệp"
        },
        {
          "id": "opt4",
          "text": "98% doanh nghiệp"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "VECOM EBI 2026 ghi nhận 58% doanh nghiệp có chi phí hoàn tất đơn & giao chặng cuối dưới 10% doanh thu TMĐT.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_107",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Trong Slide 35 về Bước 1 (Thấu hiểu khách hàng), bốn nội dung chính người bán cần tìm hiểu là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ cần biết tổng số nhân viên của sàn Shopee"
        },
        {
          "id": "opt2",
          "text": "Chỉ cần biết tên đường nơi khách sinh sống"
        },
        {
          "id": "opt3",
          "text": "Phân khúc & chân dung KH; quá trình mua sắm trên sàn; hành vi tìm kiếm & cơ chế hiển thị của sàn; các yếu tố KH quan tâm khi quyết định mua"
        },
        {
          "id": "opt4",
          "text": "Chỉ cần xem biểu phí thuế xuất nhập khẩu"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 35 tóm lược 4 trụ cột của Bước 1 Thấu hiểu khách hàng khi kinh doanh trên sàn TMĐT.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_108",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Trong cơ chế hiển thị tìm kiếm của Shopee (Slide 40), vì sao 'Tốc độ xử lý đơn hàng & Vận chuyển' lại ảnh hưởng đến thứ hạng sản phẩm?",
      "options": [
        {
          "id": "opt1",
          "text": "Tốc độ xử lý đơn hoàn toàn không liên quan đến thứ hạng tìm kiếm"
        },
        {
          "id": "opt2",
          "text": "Vì Shopee phạt các shop giao hàng quá nhanh"
        },
        {
          "id": "opt3",
          "text": "Vì thuật toán sàn ưu tiên hiển thị những gian hàng giao nhanh, xử lý đơn ổn định nhằm đảm bảo trải nghiệm tốt cho người mua"
        },
        {
          "id": "opt4",
          "text": "Vì tốc độ xử lý đơn giúp tự động dịch tên sản phẩm sang tiếng Anh"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Tốc độ xử lý đơn hàng & vận chuyển là một trong các yếu tố trực tiếp cấu thành điểm chất lượng hiển thị sản phẩm trên Shopee.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_109",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Theo số liệu Slide 45, có bao nhiêu % khách hàng quan tâm đến 'Chính sách đổi trả, bảo hành rõ ràng' như một tín hiệu tạo niềm tin khi mua online?",
      "options": [
        {
          "id": "opt1",
          "text": "5%"
        },
        {
          "id": "opt2",
          "text": "95%"
        },
        {
          "id": "opt3",
          "text": "12%"
        },
        {
          "id": "opt4",
          "text": "47%"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 45 ghi chú: Chính sách đổi trả, bảo hành rõ ràng được 47% khách hàng quan tâm.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_110",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Trong Bước 2 (Lựa chọn sản phẩm, Slide 48), sáu nội dung người bán cần thực hiện lần lượt gồm những gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Hiểu động cơ & hành vi KH, hiểu đối thủ cạnh tranh, xác định USP, chọn tiêu chí sản phẩm, tìm nguồn hàng, và định giá sản phẩm"
        },
        {
          "id": "opt2",
          "text": "Chạy Shopee Ads, thuê KOC, mở livestream, tạo voucher và tạo game"
        },
        {
          "id": "opt3",
          "text": "Chỉ cần chọn sản phẩm mình thích mà không cần xem đối thủ hay giá vốn"
        },
        {
          "id": "opt4",
          "text": "Đóng gói, dán mã vận đơn, gửi shipper, nhận tiền, nộp thuế và đóng shop"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 48 liệt kê 6 nội dung của Bước 2: động cơ KH, đối thủ, USP, tiêu chí chọn sản phẩm, nguồn hàng và định giá.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_111",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Khi áp dụng bộ câu hỏi hiểu động cơ khách hàng (ví dụ ngành giày thể thao trên Slide 51), câu hỏi 'Mất khoảng bao lâu khách hàng sẽ muốn mua một đôi giày mới?' giúp shop xác định yếu tố nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Mức thuế khấu trừ của sàn TMĐT"
        },
        {
          "id": "opt2",
          "text": "Phí hạ tầng cố định của Shopee"
        },
        {
          "id": "opt3",
          "text": "Vòng đời sản phẩm và chu kỳ tái tiêu dùng để lên kế hoạch chăm sóc, nhắc mua lại"
        },
        {
          "id": "opt4",
          "text": "Kích thước thùng các-tông đóng hàng"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Hiểu chu kỳ mua lại giúp dự báo tần suất quay lại của khách hàng và thiết kế chiến dịch giữ chân/chăm sóc khách cũ đúng thời điểm.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_112",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Trong 15 tiêu chí chọn sản phẩm bán trên sàn TMĐT (Slide 56), vì sao tiêu chí 'Bán sản phẩm mà khách hàng không dễ mua gần nơi ở' lại mang lại lợi thế?",
      "options": [
        {
          "id": "opt1",
          "text": "Vì khách hàng sẵn sàng đặt mua online và chấp nhận thời gian chờ giao hàng thay vì ra tiệm tạp hóa gần nhà mua ngay"
        },
        {
          "id": "opt2",
          "text": "Vì những sản phẩm này luôn được sàn miễn phí vận chuyển toàn quốc"
        },
        {
          "id": "opt3",
          "text": "Vì pháp luật cấm bán sản phẩm đó ở cửa hàng truyền thống"
        },
        {
          "id": "opt4",
          "text": "Vì sản phẩm đó không cần đóng gói khi vận chuyển"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Sản phẩm khó tìm mua gần nhà (đặc sản vùng miền, đồ ngách, phụ kiện chuyên dụng) tạo động lực mạnh để khách đặt mua online.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_113",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Trong cơ cấu danh mục sản phẩm (Slide 54), vai trò chính của 'Sản phẩm cuối phễu' (chiếm 10–20% số lượng SP trong shop) là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Bán lỗ giá 1k để kéo lượt xem ban đầu"
        },
        {
          "id": "opt2",
          "text": "Sản phẩm không có hình ảnh mô tả"
        },
        {
          "id": "opt3",
          "text": "Gia tăng tỷ lệ lợi nhuận ở mức cao cho shop (thường là sản phẩm cao cấp, bộ combo lớn hoặc phụ kiện biên lãi tốt)"
        },
        {
          "id": "opt4",
          "text": "Sản phẩm bị lỗi cần thanh lý gấp"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Sản phẩm cuối phễu (10–20%) có biên lợi nhuận cao giúp tối ưu tổng lợi nhuận của gian hàng sau khi đã có lòng tin từ khách hàng.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_114",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Trong 10 ngành hàng chính trên Shopee (Slide 55), nhóm ngành hàng 'Điện tử' gồm 5 nhóm ngành hàng nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Nhà sách, Đồ chơi, Văn phòng phẩm, Voucher, Ô tô"
        },
        {
          "id": "opt2",
          "text": "Điện thoại & Phụ kiện, Thiết bị điện tử, Máy tính & Laptop, Máy ảnh – Máy quay phim, Thiết bị điện gia dụng"
        },
        {
          "id": "opt3",
          "text": "Mẹ & Bé, Bách hóa, Sức khỏe, Sắc đẹp, Thú cưng"
        },
        {
          "id": "opt4",
          "text": "Thời trang nam, Thời trang nữ, Giày dép, Đồng hồ, Túi ví"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Ngành hàng Điện tử gồm 5 nhóm: Điện thoại & Phụ kiện, Thiết bị điện tử, Máy tính & Laptop, Máy ảnh – Máy quay phim, Thiết bị điện gia dụng.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_115",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Khi chọn mô hình kinh doanh trên sàn TMĐT (Slide 57), ưu điểm lớn nhất của 'Mô hình nhà phân phối độc quyền' hoặc 'Mô hình nhà sản xuất' so với 'Dropship' là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Không phải chịu phí xử lý giao dịch của sàn"
        },
        {
          "id": "opt2",
          "text": "Không cần bỏ bất kỳ đồng vốn nào"
        },
        {
          "id": "opt3",
          "text": "Không cần chăm sóc khách hàng"
        },
        {
          "id": "opt4",
          "text": "Chủ động nguồn hàng, kiểm soát chất lượng và giá bán, biên lợi nhuận cao và ít bị cạnh tranh phá giá trực tiếp"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Nhà sản xuất và NPP độc quyền làm chủ nguồn cung, chất lượng và biên lợi nhuận, tạo lợi thế cạnh tranh bền vững hơn nhiều so với Dropship.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_116",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Một shop mới gia nhập ngành hàng đồ gia dụng phổ thông, đặt mức giá thấp hơn mặt bằng thị trường và chạy ít khuyến mãi để tiết kiệm chi phí quảng bá. Theo ma trận Slide 59, đây là chiến lược định giá nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Hớt váng từ từ"
        },
        {
          "id": "opt2",
          "text": "Xâm nhập chớp nhoáng"
        },
        {
          "id": "opt3",
          "text": "Hớt váng chớp nhoáng"
        },
        {
          "id": "opt4",
          "text": "Xâm nhập từ từ"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Sản phẩm bình thường – Giá thấp kết hợp Khuyến mãi ít thuộc ô chiến lược Xâm nhập từ từ.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_117",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Một thương hiệu ra mắt mẫu tai nghe chống ồn độc đáo, định giá cao đồng thời đổ ngân sách khuyến mãi và truyền thông rầm rộ để chiếm lĩnh nhanh phân khúc cao cấp. Theo ma trận Slide 59, đây là chiến lược nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Xâm nhập chớp nhoáng"
        },
        {
          "id": "opt2",
          "text": "Xâm nhập từ từ"
        },
        {
          "id": "opt3",
          "text": "Hớt váng chớp nhoáng"
        },
        {
          "id": "opt4",
          "text": "Hớt váng từ từ"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Sản phẩm độc đáo – Giá cao + Khuyến mãi nhiều là chiến lược Hớt váng chớp nhoáng.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_118",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Vì sao định giá sản phẩm trên sàn TMĐT chỉ dựa trên 'Giá vốn + Lãi mong muốn' mà quên tính các loại phí sàn, thuế và hoàn hàng thường khiến shop bị lỗ thực tế?",
      "options": [
        {
          "id": "opt1",
          "text": "Vì giá vốn luôn tự động giảm một nửa sau khi đăng bán"
        },
        {
          "id": "opt2",
          "text": "Vì tổng phí sàn (phí cố định, phí xử lý giao dịch, phí hạ tầng), thuế khấu trừ 1,5%, voucher, bao bì và dự phòng hoàn hàng có thể chiếm 20%–35% giá bán"
        },
        {
          "id": "opt3",
          "text": "Vì khách hàng luôn trả thêm 50% tiền boa cho shop"
        },
        {
          "id": "opt4",
          "text": "Vì sàn TMĐT cấm người bán có lợi nhuận"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Các khoản phí ẩn và phí sàn cộng dồn chiếm tỷ trọng lớn trong giá bán; nếu không đưa vào cấu trúc định giá từ đầu, bán càng nhiều có thể lỗ càng nặng.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_119",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "HARD",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Một hộ kinh doanh bán hàng trên Shopee có doanh thu giao thành công trong tháng là 80.000.000đ. Theo Nghị định 117/2025/NĐ-CP (mức 1,5% với hàng hóa), số tiền thuế sàn Shopee khấu trừ và nộp thay trong tháng đó là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "400.000đ"
        },
        {
          "id": "opt2",
          "text": "1.200.000đ (gồm 800.000đ GTGT và 400.000đ TNCN)"
        },
        {
          "id": "opt3",
          "text": "2.400.000đ"
        },
        {
          "id": "opt4",
          "text": "8.000.000đ"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Thuế GTGT = 1% × 80.000.000 = 800.000đ; Thuế TNCN = 0,5% × 80.000.000 = 400.000đ. Tổng thuế khấu trừ = 1.200.000đ.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_120",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Theo Slide 67, nếu hộ/cá nhân kinh doanh có tổng doanh thu năm dưới ngưỡng không chịu thuế (1 tỷ đồng/năm từ 01/01/2026) nhưng đã bị sàn TMĐT khấu trừ 1,5% thuế trên từng đơn thì xử lý thế nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Tự ý ngừng giao hàng để trừ lại tiền của khách"
        },
        {
          "id": "opt2",
          "text": "Yêu cầu shipper trả lại tiền mặt"
        },
        {
          "id": "opt3",
          "text": "Không có cách nào xử lý, mất hoàn toàn theo quy định"
        },
        {
          "id": "opt4",
          "text": "Thực hiện thủ tục đối chiếu/hoàn thuế theo hướng dẫn của cơ quan thuế"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 67 nêu rõ: doanh thu dưới ngưỡng nhưng đã bị sàn khấu trừ thì người bán làm theo hướng dẫn của cơ quan thuế.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_121",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Trong Slide 60, trước ngày 01/05/2026, mức Phí thanh toán Shopee (đã bao gồm thuế GTGT) áp dụng cho thẻ tín dụng, COD, chuyển khoản, SPayLater và ShopeePay là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "0%"
        },
        {
          "id": "opt2",
          "text": "12%"
        },
        {
          "id": "opt3",
          "text": "1,5%"
        },
        {
          "id": "opt4",
          "text": "4,91%"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Bảng Slide 60 cập nhật ngày 26-08-2025 ghi mức Phí thanh toán là 4,91% (sau đó từ 01/05/2026 tăng lên 6% dưới tên Phí xử lý giao dịch).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_122",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Trong bước 'Tối ưu hóa trải nghiệm khách hàng' (Slide 71), vì sao việc quản lý tốt 'Hàng đặt trước (Pre-order)' lại rất quan trọng trên Shopee?",
      "options": [
        {
          "id": "opt1",
          "text": "Vì tỷ lệ hàng đặt trước quá cao sẽ kéo dài thời gian giao hàng, giảm tỷ lệ chuyển đổi và có thể khiến shop không đủ điều kiện tham gia các chương trình của Shopee"
        },
        {
          "id": "opt2",
          "text": "Vì khách hàng luôn thích đợi 2 tuần mới nhận hàng"
        },
        {
          "id": "opt3",
          "text": "Vì Shopee yêu cầu 100% sản phẩm phải là hàng đặt trước 30 ngày"
        },
        {
          "id": "opt4",
          "text": "Vì hàng đặt trước được miễn hoàn toàn phí cố định"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Khách hàng TMĐT kỳ vọng giao nhanh (2–3 ngày); tỷ lệ hàng đặt trước cao không chỉ giảm trải nghiệm mua sắm mà còn là tiêu chí loại shop khỏi nhiều chương trình khuyến mãi của sàn.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_123",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Trong Bước 5 (Slide 76), nhóm công cụ nào thuộc 'Marketing trong sàn TMĐT (Traffic nội sàn)'?",
      "options": [
        {
          "id": "opt1",
          "text": "Email Marketing, Facebook Fanpage, YouTube và Zalo OA"
        },
        {
          "id": "opt2",
          "text": "SEO bài blog trên WordPress và Google Ads"
        },
        {
          "id": "opt3",
          "text": "Mã giảm giá, giảm giá sản phẩm, tặng quà khi phát sinh đơn, combo khuyến mãi, miễn phí vận chuyển, mua kèm và quảng cáo trên sàn"
        },
        {
          "id": "opt4",
          "text": "Báo in và đài phát thanh địa phương"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 76 liệt kê 7 công cụ traffic nội sàn: mã giảm giá, giảm giá SP, tặng quà, combo khuyến mãi, miễn phí vận chuyển, mua kèm và quảng cáo trên sàn.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_124",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Trong bảng so sánh 4 mô hình Fulfillment (Slide 79), mô hình nào có tốc độ giao hàng nhanh và được sàn ưu tiên hiển thị?",
      "options": [
        {
          "id": "opt1",
          "text": "Kho Shopee (FBS)"
        },
        {
          "id": "opt2",
          "text": "Gửi hàng qua xe khách liên tỉnh"
        },
        {
          "id": "opt3",
          "text": "Dropship"
        },
        {
          "id": "opt4",
          "text": "Shop tự xử lý không có sẵn hàng"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Kho Shopee (FBS) có tốc độ xử lý nhanh và được ưu tiên hiển thị trên sàn Shopee.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_125",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Theo bảng đóng gói thực phẩm Slide 83, nhóm thực phẩm nào KHÔNG đánh dấu sử dụng 'hộp các-tông/hộp cách nhiệt và chất độn xốp' nhưng vẫn phải đóng gói riêng biệt, dùng xốp bong bóng và dán nhãn cảnh báo?",
      "options": [
        {
          "id": "opt1",
          "text": "Thực phẩm đông lạnh"
        },
        {
          "id": "opt2",
          "text": "Thực phẩm tươi (hoặc thực phẩm đã nướng dùng hộp/chất độn tùy đặc tính; cụ thể trong bảng Slide 83 có 5/6 nhóm dùng hộp các-tông/cách nhiệt và chất độn xốp, 1 nhóm chỉ đóng gói riêng biệt, xốp bong bóng và dán nhãn)"
        },
        {
          "id": "opt3",
          "text": "Thực phẩm ướp lạnh"
        },
        {
          "id": "opt4",
          "text": "Thực phẩm sống"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Bảng Slide 83 nêu rõ các tiêu chuẩn đóng gói chuyên biệt theo từng nhóm thực phẩm (đặc biệt đông lạnh & ướp lạnh phải có đá gel + hộp cách nhiệt; phần lớn đều cần dán nhãn Hàng dễ hư hỏng/Hàng dễ vỡ).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_126",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Trong bảng Sao Quả Tạ (Slide 86), hành vi 'Đăng bán sản phẩm cấm theo quy định của Shopee và Nhà nước Việt Nam' hoặc 'Đăng bán hàng giả/nhái, vi phạm bản quyền' bị phạt bao nhiêu điểm?",
      "options": [
        {
          "id": "opt1",
          "text": "1–2 điểm Sao Quả Tạ (kèm gỡ/xóa sản phẩm và nguy cơ khóa tài khoản nếu nghiêm trọng)"
        },
        {
          "id": "opt2",
          "text": "Được cộng 1 điểm uy tín"
        },
        {
          "id": "opt3",
          "text": "Chỉ bị phạt nếu bán trên 100 triệu đồng"
        },
        {
          "id": "opt4",
          "text": "Không bị tính điểm Sao Quả Tạ"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 86 ghi mức phạt 1–2 điểm Sao Quả Tạ cho các vi phạm đăng bán sản phẩm cấm, hàng giả/nhái/bản quyền, hoặc vi phạm từ khóa/giá ảo/trùng lặp.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_127",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Theo bảng Sao Quả Tạ trên Slide 87, vi phạm nghiêm trọng trên Shopee Live (nội dung nhạy cảm, quấy rối người khác) bị xử phạt như thế nào?",
      "options": [
        {
          "id": "opt1",
          "text": "1 điểm Sao Quả Tạ và không bao giờ bị khóa tài khoản"
        },
        {
          "id": "opt2",
          "text": "Chỉ bị tắt tiếng trong 5 phút"
        },
        {
          "id": "opt3",
          "text": "Miễn phạt nếu có trên 1.000 người xem"
        },
        {
          "id": "opt4",
          "text": "3 điểm Sao Quả Tạ; nếu lặp lại các vi phạm nghiêm trọng sẽ bị tạm khóa tài khoản"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 87 quy định: Nội dung không phù hợp trên Shopee Live bị phạt 3 điểm; lặp lại vi phạm nghiêm trọng sẽ bị tạm khóa tài khoản.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_128",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Trong 6 loại Tin nhắn vi phạm trên Shopee (Slide 85), hành vi 'Gửi liên tục và lặp lại rất nhiều tin nhắn với mục đích quảng cáo hoặc lừa đảo' thuộc loại vi phạm nào và bị xử lý ra sao ở Slide 87?",
      "options": [
        {
          "id": "opt1",
          "text": "Tin nhắn tự động hợp lệ – không bị phạt"
        },
        {
          "id": "opt2",
          "text": "Spam tin nhắn – có thể bị Cấm / Hạn chế tài khoản"
        },
        {
          "id": "opt3",
          "text": "Chăm sóc khách hàng tích cực – được thưởng Xu"
        },
        {
          "id": "opt4",
          "text": "Chỉ bị phạt 0,1 điểm"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Spam tin nhắn nằm trong danh mục Tin nhắn vi phạm (Slide 85) và bị xử lý Cấm/Hạn chế tài khoản (Slide 87).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_129",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "HARD",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Một shop trong tuần có 200 đơn hàng: 150 đơn giao thành công, 25 đơn shop tự hủy do hết hàng, 10 đơn hệ thống tự hủy do quá hạn giao, 15 đơn khách trả hàng hoàn tiền do giao sai mẫu. Tỷ lệ NFR của shop là bao nhiêu và bị phạt bao nhiêu điểm Sao Quả Tạ?",
      "options": [
        {
          "id": "opt1",
          "text": "NFR = 25% (>10%) với 50 đơn không thành công (≥30 đơn) ⇒ bị phạt 2 điểm Sao Quả Tạ"
        },
        {
          "id": "opt2",
          "text": "NFR = 12,5% ⇒ không bị phạt"
        },
        {
          "id": "opt3",
          "text": "NFR = 75% ⇒ bị phạt 4 điểm Sao Quả Tạ"
        },
        {
          "id": "opt4",
          "text": "NFR = 25% ⇒ bị phạt 1 điểm Sao Quả Tạ"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Tổng đơn không thành công lỗi shop = 25 + 10 + 15 = 50 đơn (≥30 đơn). NFR = 50/200 = 25% (>10% và <60%). Theo Slide 86, NFR >10% và ≥30 đơn bị phạt 2 điểm Sao Quả Tạ.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_130",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "HARD",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Shop P trong tuần có 40 đơn hàng nhưng có tới 25 đơn không thành công do lỗi người bán (hết hàng và giao sai). NFR của Shop P là bao nhiêu và bị phạt mấy điểm Sao Quả Tạ?",
      "options": [
        {
          "id": "opt1",
          "text": "NFR = 62,5% (≥60% và <30 đơn) ⇒ bị phạt 3 điểm Sao Quả Tạ"
        },
        {
          "id": "opt2",
          "text": "NFR = 62,5% ⇒ bị phạt 4 điểm Sao Quả Tạ"
        },
        {
          "id": "opt3",
          "text": "NFR = 37,5% ⇒ bị phạt 2 điểm Sao Quả Tạ"
        },
        {
          "id": "opt4",
          "text": "NFR = 62,5% ⇒ bị phạt 1 điểm Sao Quả Tạ"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "NFR = 25 / 40 = 62,5% (≥60%) và số đơn lỗi là 25 (<30 đơn). Theo bảng Slide 86, mức phạt là 3 điểm Sao Quả Tạ.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_131",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Một shop có 150 đơn hàng trong tuần, trong đó 20 đơn bàn giao trễ cho đơn vị vận chuyển. Tỷ lệ giao hàng trễ (LSR) là bao nhiêu và shop bị phạt mấy điểm Sao Quả Tạ?",
      "options": [
        {
          "id": "opt1",
          "text": "LSR ≈ 13,3% (>10% và <30 đơn) ⇒ bị phạt 1 điểm Sao Quả Tạ"
        },
        {
          "id": "opt2",
          "text": "LSR ≈ 20% ⇒ bị khóa tài khoản ngay"
        },
        {
          "id": "opt3",
          "text": "LSR ≈ 13,3% ⇒ bị phạt 2 điểm Sao Quả Tạ"
        },
        {
          "id": "opt4",
          "text": "LSR ≈ 7,5% ⇒ không bị phạt"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "LSR = 20 / 150 ≈ 13,33% (>10%) và số đơn trễ là 20 (<30 đơn) ⇒ phạt 1 điểm Sao Quả Tạ.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_132",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Shop Q trong tuần có 250 đơn hàng, trong đó có 35 đơn giao trễ. Tỷ lệ LSR và mức phạt Sao Quả Tạ của Shop Q là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "LSR = 14% ⇒ bị phạt 1 điểm Sao Quả Tạ"
        },
        {
          "id": "opt2",
          "text": "LSR = 35% ⇒ bị phạt 4 điểm Sao Quả Tạ"
        },
        {
          "id": "opt3",
          "text": "LSR = 14% (>10% và ≥30 đơn trễ) ⇒ bị phạt 2 điểm Sao Quả Tạ"
        },
        {
          "id": "opt4",
          "text": "LSR = 7% ⇒ không bị phạt"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "LSR = 35 / 250 = 14% (>10%) và có 35 đơn trễ (≥30 đơn) ⇒ phạt 2 điểm Sao Quả Tạ.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_133",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "HARD",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Một sản phẩm bán giá 100.000đ trên Shopee (giá vốn 55.000đ, phí cố định 12%, phí xử lý giao dịch 6%, phí hạ tầng 3.000đ, thuế 1,5%, bao bì 2.500đ, voucher 5.000đ, dự phòng hoàn hàng 1.000đ). Lãi gộp thực mỗi đơn của sản phẩm này là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "5.000đ (5% giá bán)"
        },
        {
          "id": "opt2",
          "text": "45.000đ (45% giá bán)"
        },
        {
          "id": "opt3",
          "text": "25.500đ (25,5% giá bán)"
        },
        {
          "id": "opt4",
          "text": "14.000đ (14% giá bán)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Tổng chi phí ngoài giá vốn = 12.000 + 6.000 + 3.000 + 1.500 + 2.500 + 5.000 + 1.000 = 31.000đ. Lãi gộp = 100.000 - 55.000 - 31.000 = 14.000đ.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_134",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "HARD",
      "bloomLevel": "ANALYZE",
      "cloCode": "CLO2",
      "content": "Ở câu hỏi trên (lãi gộp trước quảng cáo là 14.000đ/đơn với giá bán 100.000đ), nếu shop chạy Shopee Ads với CPO = 18.000đ/đơn thì kết quả kinh doanh của đơn hàng quảng cáo đó ra sao?",
      "options": [
        {
          "id": "opt1",
          "text": "Bị lỗ 4.000đ trên mỗi đơn hàng phát sinh từ quảng cáo"
        },
        {
          "id": "opt2",
          "text": "Lãi 14.000đ vì chi phí quảng cáo không trừ vào lợi nhuận"
        },
        {
          "id": "opt3",
          "text": "Đạt đúng điểm hòa vốn"
        },
        {
          "id": "opt4",
          "text": "Vẫn lãi 27.000đ trên mỗi đơn hàng"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Lãi gộp trước quảng cáo là 14.000đ nhưng CPO là 18.000đ ⇒ Lợi nhuận ròng = 14.000 - 18.000 = -4.000đ/đơn (lỗ).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_135",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Trong 9 bước của quá trình mua sắm trên sàn TMĐT (Slide 39), bước cuối cùng sau khi khách hàng 'Nhận hàng' là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Tìm kiếm lại từ khóa mới"
        },
        {
          "id": "opt2",
          "text": "Chọn phương thức thanh toán"
        },
        {
          "id": "opt3",
          "text": "Review (đánh giá) sản phẩm"
        },
        {
          "id": "opt4",
          "text": "Cho sản phẩm vào giỏ hàng"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Bước 8 là Nhận hàng và Bước 9 (cuối cùng) là Review sản phẩm — đây cũng là đầu vào niềm tin cho những khách hàng mua sau.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_136",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Dựa trên dữ liệu Slide 31 (~429,7 nghìn tỷ đồng doanh số 4 sàn năm 2025, tăng 34,8%) và câu hỏi thảo luận Slide 31–32, khi chọn mở shop giữa Shopee, TikTok Shop hay sàn nội địa, sinh viên Logistics cần xét thêm yếu tố quan trọng nào ngoài thị phần?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ chọn sàn nào ít người dùng nhất để đỡ phải đóng gói"
        },
        {
          "id": "opt2",
          "text": "Khả năng giao hàng, năng lực xử lý đơn hàng và đặc thù hành vi mua sắm/nội dung của từng sàn"
        },
        {
          "id": "opt3",
          "text": "Chỉ cần chọn sàn có logo màu đẹp nhất"
        },
        {
          "id": "opt4",
          "text": "Bỏ qua hoàn toàn chi phí vận chuyển và hoàn hàng"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 31–32 nhấn mạnh quyết định chọn sàn phải gắn với năng lực vận hành giao hàng, xử lý đơn và sự phù hợp với sản phẩm/khách hàng.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_137",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Khi khách hàng tìm kiếm trên sàn TMĐT, nhóm yếu tố nào sau đây ảnh hưởng trực tiếp tới quyết định mua (Slide 42)?",
      "options": [
        {
          "id": "opt1",
          "text": "Phụ thuộc vào tên miền website của nhà cung cấp nguyên liệu"
        },
        {
          "id": "opt2",
          "text": "Chỉ có duy nhất một yếu tố là giá rẻ nhất"
        },
        {
          "id": "opt3",
          "text": "Chỉ phụ thuộc vào số lượng sản phẩm đăng tải trong shop"
        },
        {
          "id": "opt4",
          "text": "Giá cả, thời gian giao hàng, ưu đãi, review sản phẩm, feedback gian hàng, hình ảnh/video, trang trí gian hàng và tương tác trong/sau bán"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 42 liệt kê đầy đủ 8 nhóm yếu tố tác động tới quyết định mua sắm của khách hàng trên sàn TMĐT.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_138",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Trong 15 tiêu chí chọn sản phẩm trên sàn TMĐT (Slide 56), vì sao tiêu chí 'Có thể cung cấp số lượng lớn khi nhu cầu tăng cao' rất quan trọng đối với shop chạy chiến dịch sale lớn?",
      "options": [
        {
          "id": "opt1",
          "text": "Vì sàn TMĐT phạt các shop bán dưới 10.000 đơn/ngày"
        },
        {
          "id": "opt2",
          "text": "Để không cần sử dụng đơn vị vận chuyển"
        },
        {
          "id": "opt3",
          "text": "Để shop có thể tự tăng giá gấp 3 lần trong ngày sale"
        },
        {
          "id": "opt4",
          "text": "Tránh tình trạng cháy hàng đột ngột dẫn đến phải hủy đơn hàng loạt, làm tăng NFR và mất điểm hiển thị/Sao Quả Tạ"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Nếu nguồn cung đứt gãy khi nhu cầu tăng vọt (flash sale, livestream), shop buộc phải hủy đơn hoặc giao trễ, dẫn tới tăng NFR/LSR và tụt thứ hạng tìm kiếm.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_139",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Nhận định nào sau đây là ĐÚNG về sự khác nhau giữa mô hình 'Kho Shopee (FBS)' và 'Thuê kho 3PL' (Slide 79)?",
      "options": [
        {
          "id": "opt1",
          "text": "Cả FBS và 3PL đều do chủ shop tự đóng gói tại nhà"
        },
        {
          "id": "opt2",
          "text": "3PL chỉ được phép dùng cho mô hình Dropship"
        },
        {
          "id": "opt3",
          "text": "FBS miễn phí hoàn toàn mọi chi phí lưu kho và xử lý đơn"
        },
        {
          "id": "opt4",
          "text": "FBS do Shopee vận hành và chỉ phục vụ đơn Shopee (được ưu tiên hiển thị); 3PL do bên thứ ba vận hành, phù hợp bán đa sàn với đơn lớn"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "FBS tối ưu cho shop bán chủ lực trên Shopee và đủ điều kiện của sàn; 3PL linh hoạt cho doanh nghiệp bán đa kênh/đa sàn.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_140",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Một sinh viên khởi nghiệp vốn rất ít (5 triệu đồng) muốn thử nghiệm thị trường cho 10 mẫu phụ kiện mới trước khi quyết định nhập số lượng lớn. Mô hình xử lý đơn hàng nào trong Slide 79 phù hợp nhất ở giai đoạn thử nghiệm này?",
      "options": [
        {
          "id": "opt1",
          "text": "Thuê kho 3PL diện tích 500m²"
        },
        {
          "id": "opt2",
          "text": "Dropship (hoặc kết hợp bán hàng Order)"
        },
        {
          "id": "opt3",
          "text": "Đăng ký làm nhà phân phối độc quyền toàn quốc"
        },
        {
          "id": "opt4",
          "text": "Xây dựng nhà máy sản xuất riêng"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Bảng Slide 79 chỉ rõ Dropship không cần tồn kho, phù hợp nhất để thử nghiệm sản phẩm khi vốn ít.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_141",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Trong Slide 85 về Tin nhắn vi phạm, hành vi gửi 'Thông tin không chính xác về giá cả, mô tả hoặc công dụng sản phẩm nhằm đánh lừa người xem' thuộc nhóm vi phạm nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Nội dung chất lượng thấp"
        },
        {
          "id": "opt2",
          "text": "Sản phẩm không phù hợp"
        },
        {
          "id": "opt3",
          "text": "Thông tin sai lệch"
        },
        {
          "id": "opt4",
          "text": "Hướng đến giao dịch ngoài Shopee"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 85 phân loại rõ 6 nhóm tin nhắn vi phạm: Nội dung chất lượng thấp, Nội dung không phù hợp, Thông tin sai lệch, Hướng đến giao dịch ngoài Shopee, Spam, và Sản phẩm không phù hợp.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_142",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO1",
      "content": "Trong các tài liệu tham khảo chính thống về TMĐT Việt Nam được giới thiệu ở Slide 7 Buổi 3, tên viết tắt của Báo cáo Chỉ số Thương mại điện tử Việt Nam do VECOM phát hành là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "FBS"
        },
        {
          "id": "opt2",
          "text": "EBI (E-Business Index)"
        },
        {
          "id": "opt3",
          "text": "USP"
        },
        {
          "id": "opt4",
          "text": "KPI"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 7 và Slide 29 giới thiệu Báo cáo Chỉ số Thương mại điện tử Việt Nam (EBI) do Hiệp hội TMĐT Việt Nam (VECOM) phát hành hằng năm.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_143",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Cổng thông tin điện tử chính thức của Bộ Công Thương về quản lý hoạt động TMĐT và tra cứu văn bản pháp luật TMĐT được nêu trên Slide 7 là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "canva.com"
        },
        {
          "id": "opt2",
          "text": "facebook.com"
        },
        {
          "id": "opt3",
          "text": "tiktok.com"
        },
        {
          "id": "opt4",
          "text": "online.gov.vn (và idea.gov.vn – Cục TMĐT & Kinh tế số)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 7 dẫn nguồn chính thống gồm online.gov.vn (Cổng thông tin Quản lý hoạt động TMĐT) và idea.gov.vn (Cục TMĐT & Kinh tế số – Bộ Công Thương).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_144",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO2",
      "content": "Shop R bán đồ ăn vặt có 5.000 lượt truy cập, CR = 4%, AOV = 120.000đ. Trong đó tỷ lệ hoàn hàng là 10%. Doanh thu đặt hàng và doanh thu thực giao thành công (NMV) lần lượt là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "Doanh thu đặt hàng = 20.000.000đ; NMV = 18.000.000đ"
        },
        {
          "id": "opt2",
          "text": "Doanh thu đặt hàng = 24.000.000đ; NMV = 24.000.000đ"
        },
        {
          "id": "opt3",
          "text": "Doanh thu đặt hàng = 12.000.000đ; NMV = 10.800.000đ"
        },
        {
          "id": "opt4",
          "text": "Doanh thu đặt hàng = 24.000.000đ; NMV = 21.600.000đ"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Số đơn đặt = 5.000 × 4% = 200 đơn. Doanh thu đặt = 200 × 120.000 = 24.000.000đ. Giao thành công 90% ⇒ NMV = 24.000.000 × 90% = 21.600.000đ.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_145",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Khi một shop tự ý đặt giá bán lên cao gấp đôi rồi giảm giá 50% để đánh lừa người mua (giá ảo), hành vi này thuộc nhóm vi phạm nào trong hệ thống Sao Quả Tạ Shopee (Slide 86)?",
      "options": [
        {
          "id": "opt1",
          "text": "Chiến lược định giá hợp lệ được Shopee khuyến khích"
        },
        {
          "id": "opt2",
          "text": "Nhóm Xử lý đơn hàng"
        },
        {
          "id": "opt3",
          "text": "Đăng bán sản phẩm vi phạm (vi phạm từ khóa, giá ảo, sản phẩm trùng lặp) – bị phạt 1–2 điểm Sao Quả Tạ"
        },
        {
          "id": "opt4",
          "text": "Nhóm Chăm sóc khách hàng"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 86 liệt kê giá ảo, spam từ khóa, đăng sản phẩm trùng lặp vào nhóm vi phạm sản phẩm/nội dung sản phẩm (1–2 điểm Sao Quả Tạ).",
      "points": 1
    },
    {
      "id": "q_emarc_b3_146",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Trong 10 ngành hàng chính trên Shopee (Slide 55), ngành hàng 'Thời trang' bao gồm bao nhiêu nhóm ngành hàng con?",
      "options": [
        {
          "id": "opt1",
          "text": "20 nhóm ngành hàng"
        },
        {
          "id": "opt2",
          "text": "4 nhóm ngành hàng"
        },
        {
          "id": "opt3",
          "text": "2 nhóm ngành hàng"
        },
        {
          "id": "opt4",
          "text": "9 nhóm ngành hàng (Thời trang nam/nữ/trẻ em, giày dép nam/nữ, thể thao & du lịch, phụ kiện thời trang, túi ví, đồng hồ)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 55 nêu ngành hàng Thời trang gồm 9 nhóm ngành hàng con.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_147",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO1",
      "content": "Vì sao tốc độ tăng trưởng TMĐT Việt Nam (20% năm 2024, 21%–35% năm 2025) đồng thời tạo áp lực lớn lên vấn đề 'Thách thức với môi trường' (Slide 19)?",
      "options": [
        {
          "id": "opt1",
          "text": "Vì hàng tỷ bưu gửi mỗi năm (4,2 tỷ bưu gửi năm 2025) phát sinh lượng khổng lồ rác thải bao bì nhựa, băng keo, xốp chống sốc và khí thải vận chuyển chặng cuối"
        },
        {
          "id": "opt2",
          "text": "Vì khách hàng mua online không sử dụng điện thoại"
        },
        {
          "id": "opt3",
          "text": "Vì thanh toán không dùng tiền mặt gây ô nhiễm nguồn nước"
        },
        {
          "id": "opt4",
          "text": "Vì các sàn TMĐT sử dụng quá nhiều giấy in báo"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Sự bùng nổ đơn hàng (4,2 tỷ bưu gửi/năm) tạo áp lực lớn về rác thải đóng gói và phát thải giao hàng, đòi hỏi xu hướng TMĐT xanh và logistics xanh.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_148",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "ANALYZE",
      "cloCode": "CLO2",
      "content": "Trong bài toán cấu trúc chi phí đơn hàng TMĐT (Slide 80), nếu một shop muốn giảm chi phí để tăng lãi gộp mà KHÔNG làm giảm chất lượng sản phẩm hay tăng giá bán, biện pháp vận hành nào sau đây hiệu quả nhất?",
      "options": [
        {
          "id": "opt1",
          "text": "Giao hàng thiếu phụ kiện cho khách"
        },
        {
          "id": "opt2",
          "text": "Không bọc chống sốc cho hàng dễ vỡ để tiết kiệm 1.000đ"
        },
        {
          "id": "opt3",
          "text": "Giảm tỷ lệ hoàn hàng (nhờ mô tả đúng sự thật, đóng gói kỹ, giao nhanh) và tối ưu chi phí bao bì khi nhập số lượng lớn"
        },
        {
          "id": "opt4",
          "text": "Tự ý bỏ nộp khoản thuế khấu trừ 1,5% của sàn"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Thuế và phí sàn là quy định bắt buộc; giảm tỷ lệ hoàn hàng và tối ưu quy trình/bao bì giúp cải thiện biên lợi nhuận bền vững mà không gây rủi ro khiếu nại.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_149",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO2",
      "content": "Trong Slide 89, yếu tố nào sau đây KHÔNG nằm trong 4 nhóm chỉ tiêu chính đo lường hiệu quả gian hàng trên sàn TMĐT?",
      "options": [
        {
          "id": "opt1",
          "text": "Diện tích mặt bằng thuê tại trung tâm thương mại"
        },
        {
          "id": "opt2",
          "text": "Lượt truy cập (Traffic) và Tỷ lệ chuyển đổi (CR)"
        },
        {
          "id": "opt3",
          "text": "Giá trị đơn hàng trung bình (AOV)"
        },
        {
          "id": "opt4",
          "text": "Số lần quay lại mua hàng"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "4 nhóm chỉ tiêu đo lường hiệu quả gian hàng trên sàn TMĐT gồm: Lượt truy cập, Tỷ lệ chuyển đổi, Giá trị đơn hàng và Số lần quay lại mua hàng.",
      "points": 1
    },
    {
      "id": "q_emarc_b3_150",
      "chapterCategory": "Buổi 3: Tổng quan về E-Commerce",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO2",
      "content": "Thông điệp cốt lõi khi kết thúc Buổi 3 về việc kinh doanh thành công trên sàn TMĐT là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ cần giảm giá rẻ nhất thị trường bất chấp thua lỗ"
        },
        {
          "id": "opt2",
          "text": "Phải kết hợp đồng bộ cả 7 bước từ thấu hiểu khách hàng, chọn sản phẩm, tính đúng đủ phí sàn & thuế, tối ưu trải nghiệm đến vận hành logistics và đo lường hiệu quả"
        },
        {
          "id": "opt3",
          "text": "Chỉ cần đăng sản phẩm thật nhiều, không cần quan tâm phí sàn hay vận hành"
        },
        {
          "id": "opt4",
          "text": "Chỉ cần chạy quảng cáo ngoại sàn mà bỏ qua tối ưu gian hàng nội sàn"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Kinh doanh bền vững trên sàn TMĐT đòi hỏi sự phối hợp chặt chẽ giữa Marketing (thu hút, chuyển đổi) và Vận hành/Logistics/Tài chính (định giá đúng phí, giao nhanh, ít hoàn).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_001",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Slide 6 Buổi 4 & 5, quy tắc đặt tên Shop trên Shopee đối với 'Cửa hàng chính hãng' của một thương hiệu là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Tên thương hiệu + Official Store (ví dụ: ABC Official Store)"
        },
        {
          "id": "opt2",
          "text": "Tên người bán + Shopee Official"
        },
        {
          "id": "opt3",
          "text": "Tên thương hiệu + Authorised Store bởi Tên Người bán"
        },
        {
          "id": "opt4",
          "text": "Tên sản phẩm + Giá rẻ nhất"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 6 quy định: Cửa hàng chính hãng đặt là 'Tên thương hiệu + Official Store' (hoặc 'Tên nhà bán lẻ + Official Store'); Cửa hàng ủy quyền đặt là 'Tên thương hiệu + Authorised Store bởi Tên Người bán' (1 thương hiệu) hoặc 'Tên Người bán + Authorised Store' (nhiều thương hiệu).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_002",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Slide 6, nếu một người bán XYZ được ủy quyền bán sản phẩm của duy nhất một thương hiệu ABC trên Shopee, cách đặt tên Cửa hàng ủy quyền chuẩn là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "ABC Authorised Store bởi XYZ"
        },
        {
          "id": "opt2",
          "text": "XYZ Official Store"
        },
        {
          "id": "opt3",
          "text": "ABC Shopee Mall XYZ"
        },
        {
          "id": "opt4",
          "text": "Shopee ABC Authorised"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Cửa hàng ủy quyền cho 1 thương hiệu có công thức: 'Tên thương hiệu + Authorised Store bởi Tên Người bán' (ví dụ: ABC Authorised Store bởi XYZ).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_003",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Khi đăng ký tài khoản bán hàng trên Shopee (Slide 6), vì sao giảng viên lưu ý cần chọn 'Tên đăng nhập' ngắn gọn và đầy đủ ý nghĩa?",
      "options": [
        {
          "id": "opt1",
          "text": "Vì tên đăng nhập có thể thay đổi không giới hạn mỗi giờ"
        },
        {
          "id": "opt2",
          "text": "Vì tên đăng nhập chính là đường dẫn URL của gian hàng (shopee.vn/ten_dang_nhap)"
        },
        {
          "id": "opt3",
          "text": "Vì tên đăng nhập quyết định mức phí cố định ngành hàng"
        },
        {
          "id": "opt4",
          "text": "Vì tên đăng nhập phải trùng với số Căn cước công dân"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 6 lưu ý: chọn tên đăng nhập ngắn gọn, đầy đủ ý nghĩa vì đây chính là URL của shop trên Shopee.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_004",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Slide 10, loại giấy tờ bắt buộc nào người bán cá nhân cần có để xác minh danh tính khi tạo cửa hàng trên Shopee?",
      "options": [
        {
          "id": "opt1",
          "text": "Căn cước công dân (CCCD)"
        },
        {
          "id": "opt2",
          "text": "Thẻ thư viện trường đại học"
        },
        {
          "id": "opt3",
          "text": "Sổ bảo hiểm y tế"
        },
        {
          "id": "opt4",
          "text": "Bằng lái xe mô tô hạng A1"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 10 nêu rõ: Cần phải có Căn cước công dân để xác minh danh tính khi tạo cửa hàng trên Shopee (phù hợp yêu cầu xác thực người bán của Luật TMĐT).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_005",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong 5 mẹo đặt tên Shop trên Shopee (Slide 6), mẹo nào sau đây KHÔNG nằm trong danh sách?",
      "options": [
        {
          "id": "opt1",
          "text": "Tên gọi liên quan đến ngành hàng, ngắn gọn, đơn giản"
        },
        {
          "id": "opt2",
          "text": "Đặt tên Shop có ý nghĩa và sáng tạo"
        },
        {
          "id": "opt3",
          "text": "Gắn thêm từ 'Shopee Mall' vào tên dù là shop thường để tăng độ uy tín"
        },
        {
          "id": "opt4",
          "text": "Kiểm tra để tránh vi phạm bản quyền"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Tự ý gắn từ 'Shopee' hay 'Official Store/Mall' khi không được công nhận là hành vi vi phạm đặt tên Shop và bị phạt 2 điểm Sao Quả Tạ.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_006",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo câu hỏi Quiz cuối Buổi 4 & 5, đơn hàng cần giao trong vài giờ nội thành (như đồ ăn, hàng cần gấp) nên bật kênh vận chuyển nào trên Shopee?",
      "options": [
        {
          "id": "opt1",
          "text": "Vận chuyển đường thủy"
        },
        {
          "id": "opt2",
          "text": "Tiết kiệm"
        },
        {
          "id": "opt3",
          "text": "Hỏa tốc (SPX Instant, GrabExpress, beDelivery, Ahamove)"
        },
        {
          "id": "opt4",
          "text": "Hàng cồng kềnh"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Kênh Hỏa tốc giao trong ngày/vài giờ ở nội thành, phù hợp với đồ ăn và hàng cần gấp dù phí cao hơn.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_007",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Khi thiết lập vận chuyển trên Shopee (Slide 15), kênh vận chuyển 'Tiết kiệm' phù hợp nhất với loại hàng hóa nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ áp dụng cho đơn hàng có giá trị trên 50 triệu đồng"
        },
        {
          "id": "opt2",
          "text": "Hàng cồng kềnh, không cần giao gấp (phí rẻ nhất nhưng thời gian giao lâu hơn)"
        },
        {
          "id": "opt3",
          "text": "Sản phẩm số hóa như voucher điện tử"
        },
        {
          "id": "opt4",
          "text": "Thực phẩm tươi sống và đồ ăn nóng cần giao trong 1 giờ"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 15 phân rõ: Hỏa tốc (trong ngày nội thành, đồ ăn/gấp), Nhanh (mặc định, cân bằng thời gian – chi phí), Tiết kiệm (rẻ nhất, lâu hơn, hợp hàng cồng kềnh/không gấp).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_008",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Dưới góc nhìn Logistics khi bật kênh vận chuyển trên Shopee (Slide 15), bốn yếu tố người bán cần cân nhắc là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Kích thước & trọng lượng quy đổi; khu vực khách hàng chính; thời gian chuẩn bị hàng (ảnh hưởng LSR); và chính sách Freeship"
        },
        {
          "id": "opt2",
          "text": "Không cần nhập kích thước vì sàn không tính trọng lượng quy đổi"
        },
        {
          "id": "opt3",
          "text": "Màu đồng phục của tài xế; năm thành lập hãng xe; số lượng chi nhánh ngân hàng; và số điện thoại cá nhân"
        },
        {
          "id": "opt4",
          "text": "Chỉ cần chọn duy nhất 1 hãng có màu logo giống shop"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 15 nhấn mạnh 4 cân nhắc logistics: kích thước/trọng lượng quy đổi, khu vực khách chính, thời gian chuẩn bị hàng (tác động LSR) và Freeship (52,6% người mua chọn vì freeship).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_009",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo dữ liệu Metric Q3/2026 trên Slide 16 về xu hướng đơn hàng giá trị cao (trên 1 triệu đồng chiếm 19% doanh số, tăng từ 14,5%), ba biện pháp logistics quan trọng người bán cần thực hiện là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Khai giá trị thật thấp để tránh bảo hiểm, khuyến khích 100% COD và đóng gói bằng túi mỏng"
        },
        {
          "id": "opt2",
          "text": "Khai giá trị & mua bảo hiểm hàng hóa; kiểm soát rủi ro COD (khuyến khích thanh toán trước để tránh mất phí ship 2 chiều); đóng gói chống sốc, niêm phong và quay video"
        },
        {
          "id": "opt3",
          "text": "Giao hàng không cần dán mã vận đơn"
        },
        {
          "id": "opt4",
          "text": "Chỉ gửi qua kênh Tiết kiệm và không quay video đóng gói"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Với đơn giá trị cao (>1 triệu đồng), rủi ro mất mát/hư hỏng và rủi ro bom hàng COD (mất phí vận chuyển 2 chiều) rất lớn nên cần khai giá & mua bảo hiểm, khuyến khích trả trước, đóng gói chống sốc + niêm phong + quay video.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_010",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong Slide 17 về 'Hàng thiết yếu & chuỗi lạnh' (thực phẩm/tạp hóa tăng +45%, sữa & trứng gấp đôi sản lượng), nguyên tắc quản lý tồn kho hạn sử dụng 'FEFO' có nghĩa là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Free Express For Orders (Giao hỏa tốc miễn phí)"
        },
        {
          "id": "opt2",
          "text": "Fixed E-commerce Fee Option (Phí cố định sàn TMĐT)"
        },
        {
          "id": "opt3",
          "text": "First Entered, First Ordered (Nhập sau – Xuất trước)"
        },
        {
          "id": "opt4",
          "text": "First Expired, First Out (Hết hạn trước – Xuất trước)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 17 giải thích rõ FEFO: Hết hạn trước – Xuất trước, đi cùng giao nhanh nội thành, bao bì giữ nhiệt (thùng xốp, đá gel) và giới hạn khu vực giao cho hàng tươi sống.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_011",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo bảng so sánh phí rút tiền từ Số dư TK Shopee về tài khoản ngân hàng (Slide 20), điểm khác biệt về phí giữa 'Thanh toán định kỳ' và 'Thanh toán không định kỳ' là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Thanh toán định kỳ miễn phí; Thanh toán không định kỳ mất phí 11.000đ/lần"
        },
        {
          "id": "opt2",
          "text": "Cả hai hình thức đều hoàn toàn miễn phí không giới hạn số lần"
        },
        {
          "id": "opt3",
          "text": "Cả hai hình thức đều mất phí 50.000đ/lần"
        },
        {
          "id": "opt4",
          "text": "Thanh toán định kỳ mất 11.000đ/lần; Thanh toán không định kỳ miễn phí"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 20 nêu rõ: Thanh toán định kỳ được miễn phí (tối đa 300.000.000đ/ngày), còn Thanh toán không định kỳ (rút thủ công bất kỳ lúc nào) có phí 11.000đ/lần.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_012",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Với hình thức 'Thanh toán định kỳ' trên Shopee (Slide 20), nếu chọn tần suất 02 lần/tháng hoặc 01 lần/tháng thì Shopee sẽ chuyển khoản vào thời điểm nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Chuyển khoản ngẫu nhiên không theo lịch"
        },
        {
          "id": "opt2",
          "text": "02 lần/tháng vào thứ Ba của tuần đầu tiên và tuần thứ 3 hàng tháng; 01 lần/tháng vào ngày 15 hàng tháng (trừ ngày lễ)"
        },
        {
          "id": "opt3",
          "text": "Chỉ chuyển khoản 1 lần duy nhất vào ngày 31/12 cuối năm"
        },
        {
          "id": "opt4",
          "text": "Chuyển khoản vào Chủ nhật hàng tuần"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 20 quy định lịch chuyển khoản định kỳ: 2 lần/tháng vào thứ Ba tuần 1 & tuần 3; 1 lần/tháng vào ngày 15 (trừ ngày lễ).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_013",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Khi Người bán thực hiện lệnh rút tiền thủ công ('Thanh toán không định kỳ', Slide 20), mốc giờ nào trong ngày làm việc quyết định việc Shopee chuyển khoản trong cùng ngày hay sang ngày làm việc tiếp theo?",
      "options": [
        {
          "id": "opt1",
          "text": "17 giờ (trước 17h chuyển cùng ngày làm việc; sau 17h chuyển vào ngày làm việc tiếp theo, trừ T7/CN/ngày lễ)"
        },
        {
          "id": "opt2",
          "text": "12 giờ trưa"
        },
        {
          "id": "opt3",
          "text": "23 giờ 59 phút"
        },
        {
          "id": "opt4",
          "text": "8 giờ sáng"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 20 ghi rõ mốc 17 giờ: yêu cầu trước 17h được chuyển trong cùng ngày làm việc; sau 17h sẽ chuyển vào ngày làm việc tiếp theo.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_014",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Tính năng 'Tài khoản phụ Shopee' (subaccount.shopee.com, Slide 22–43) được sử dụng nhằm mục đích chính là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Tránh đóng thuế khấu trừ 1,5% của sàn"
        },
        {
          "id": "opt2",
          "text": "Livestream trùng lặp cùng một nội dung trên 5 tài khoản cùng lúc"
        },
        {
          "id": "opt3",
          "text": "Tạo nhiều tài khoản giả để tự đặt đơn buff doanh số"
        },
        {
          "id": "opt4",
          "text": "Phân quyền cho nhân viên/thành viên nhóm cùng quản lý các phần việc của shop (chat, xử lý đơn, marketing...) mà không cần chia sẻ mật khẩu tài khoản chính"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Hệ thống Tài khoản phụ (Sub-account) giúp chủ shop phân quyền an toàn cho đội ngũ vận hành (CSKH, kho, marketing) mà vẫn kiểm soát bảo mật tài khoản chính.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_015",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Theo câu hỏi Quiz cuối Buổi 4 & 5 và Slide 45: 'Shop thường có thể tự gắn nhãn Shopee Mall / Shop Yêu Thích / Shop Yêu Thích+ vào logo hoặc hình ảnh sản phẩm dù chưa được Shopee công nhận.' Nhận định này Đúng hay Sai?",
      "options": [
        {
          "id": "opt1",
          "text": "Đúng, miễn là shop bán trên 10 đơn mỗi tháng"
        },
        {
          "id": "opt2",
          "text": "Đúng, nếu shop tự thiết kế nhãn đó trên Canva"
        },
        {
          "id": "opt3",
          "text": "Sai, đây là hành vi vi phạm quy định về logo và bản quyền của Shopee"
        },
        {
          "id": "opt4",
          "text": "Đúng, giúp tăng tỷ lệ chuyển đổi mà không bị phạt"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 45 cấm tuyệt đối việc sử dụng logo/linh vật Shopee hoặc tự ý thêm nhãn Shopee Mall / Shop Yêu Thích / Shop Yêu Thích+ vào logo và ảnh sản phẩm.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_016",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Slide 54, khi dùng công cụ 'Thêm logo vào hình ảnh' trên Shopee, tệp logo phải đáp ứng thông số kỹ thuật tối đa nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Kích thước tối đa 800 × 800 px, dung lượng tối đa 300 KB, định dạng JPEG/JPG/PNG"
        },
        {
          "id": "opt2",
          "text": "Kích thước 100 × 100 px, dung lượng 5 MB, định dạng MP4"
        },
        {
          "id": "opt3",
          "text": "Kích thước tối thiểu 4000 × 4000 px, dung lượng 50 MB, định dạng PDF"
        },
        {
          "id": "opt4",
          "text": "Không giới hạn kích thước, dung lượng hay định dạng"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 54 quy định logo tải lên tối đa 800 × 800 px, dung lượng tối đa 300 KB, hỗ trợ định dạng JPEG, JPG, PNG.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_017",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo cảnh báo trên Slide 47 về 'Mô tả shop', điều gì sẽ xảy ra nếu người bán tái phạm quy định mô tả shop đến lần thứ 2?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ bị ẩn mô tả trong 1 giờ"
        },
        {
          "id": "opt2",
          "text": "Không có bất kỳ chế tài xử phạt nào"
        },
        {
          "id": "opt3",
          "text": "Được Shopee hỗ trợ viết lại mô tả miễn phí"
        },
        {
          "id": "opt4",
          "text": "Bị KHÓA TÀI KHOẢN"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 47 cảnh báo rõ: Vi phạm quy định mô tả shop lần 2 sẽ bị KHÓA TÀI KHOẢN.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_018",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong công cụ 'Trang Trí Shop' trên Kênh Người Bán (Slide 51–52), người bán có thể nhúng video giới thiệu vào giao diện gian hàng bằng nguồn liên kết nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Đường dẫn YouTube (YouTube URL)"
        },
        {
          "id": "opt2",
          "text": "Không thể chèn video vào Trang Trí Shop"
        },
        {
          "id": "opt3",
          "text": "Tệp nén ZIP chứa video"
        },
        {
          "id": "opt4",
          "text": "Đường dẫn Google Drive cá nhân chưa công khai"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 52 hướng dẫn 6 bước kéo thả danh mục Video và dán Đường dẫn YouTube (YouTube URL) vào Trang Trí Shop.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_019",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo tiêu chuẩn Hình ảnh sản phẩm trên Shopee (Slide 60–61), mỗi sản phẩm được đăng tối đa bao nhiêu hình ảnh (bao gồm ảnh bìa) và kích thước ảnh tối thiểu là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ được đăng duy nhất 1 ảnh bìa"
        },
        {
          "id": "opt2",
          "text": "Tối đa 3 hình ảnh; kích thước tối thiểu 200 × 200 pixels"
        },
        {
          "id": "opt3",
          "text": "Tối đa 9 hình ảnh; kích thước tối thiểu 600 × 600 pixels và độ phân giải tối thiểu 72 dpi"
        },
        {
          "id": "opt4",
          "text": "Tối đa 25 hình ảnh; kích thước tối thiểu 1920 × 1080 pixels"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 60–61 quy định: tối đa 9 hình ảnh/sản phẩm (gồm ảnh bìa), kích thước tối thiểu 600 × 600 px, độ phân giải tối thiểu 72 dpi.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_020",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Về phong cách chụp ảnh sản phẩm chuẩn trên Shopee (Slide 60), sản phẩm nên chiếm ít nhất bao nhiêu % diện tích bức hình và sử dụng góc chụp nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Chụp ngược sáng trên nền tối màu và cắt xén mạnh"
        },
        {
          "id": "opt2",
          "text": "Chiếm ít nhất 70% bức hình (tốt nhất trên nền trắng), góc chụp trực diện hoặc góc 30 độ"
        },
        {
          "id": "opt3",
          "text": "Phóng to làm biến dạng tỷ lệ sản phẩm"
        },
        {
          "id": "opt4",
          "text": "Chỉ chiếm 20% bức hình, phần còn lại chèn nhiều chữ quảng cáo"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Ảnh sản phẩm chuẩn cần đủ ánh sáng, ưu tiên nền trắng, sản phẩm chiếm ít nhất 70% khung hình, góc chụp trực diện hoặc 30 độ, không biến dạng tỷ lệ.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_021",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Slide 63, công thức chuẩn đặt tên sản phẩm CÓ thương hiệu trên Shopee là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Loại sản phẩm + Thương hiệu + Tên/Mã sản phẩm + Mô tả sản phẩm"
        },
        {
          "id": "opt2",
          "text": "Tên Shop + Biểu tượng cảm xúc + Loại sản phẩm"
        },
        {
          "id": "opt3",
          "text": "Giá bán + Từ khóa 'Hàng nóng bỏng tay' + Thương hiệu"
        },
        {
          "id": "opt4",
          "text": "Chỉ ghi mã sản phẩm viết hoa toàn bộ không cần tiếng Việt"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Công thức Slide 63: Có thương hiệu = Loại SP + Thương hiệu + Tên/Mã SP + Mô tả SP (VD: Smart Tivi TCL 4K 55 inch L55U50 – Hàng chính hãng); Không có thương hiệu = Loại SP + Mô tả SP.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_022",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Dựa theo quy tắc đặt tên sản phẩm chuẩn Shopee (Slide 62–63), tiêu đề sản phẩm nào sau đây là HỢP LỆ và chuẩn SEO nhất?",
      "options": [
        {
          "id": "opt1",
          "text": "Sữa rửa mặt Neutrogena Visibly Clear 200ml dịu nhẹ cho da dầu"
        },
        {
          "id": "opt2",
          "text": "SRM Neutrogena hàng fake loại 1 siêu đẹp @@@"
        },
        {
          "id": "opt3",
          "text": "🔥[FREESHIP - SALE SỐC 50%] SỮA RỬA MẶT BÁN CHẠY NHẤT GIÁ CHỈ 99K!!!"
        },
        {
          "id": "opt4",
          "text": "SUA RUA MAT NEUTROGENA 200ML KHONG DAU"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Tiêu đề chuẩn phải là tiếng Việt có dấu, không viết hoa toàn bộ (trừ thương hiệu như ZARA, ASUS), không ký hiệu/emoji, không lời quảng cáo chủ quan ('Bán chạy nhất', 'Freeship', giá tiền) và không chứa từ 'fake/nhái'.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_023",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong quy tắc đặt tên sản phẩm (Slide 62), trường hợp ngoại lệ nào ĐƯỢC PHÉP viết hoa tất cả các chữ cái?",
      "options": [
        {
          "id": "opt1",
          "text": "Tên thương hiệu vốn được viết hoa toàn bộ như ZARA, ASUS"
        },
        {
          "id": "opt2",
          "text": "Toàn bộ tiêu đề sản phẩm ngành thời trang"
        },
        {
          "id": "opt3",
          "text": "Mọi từ khóa mô tả công dụng sản phẩm"
        },
        {
          "id": "opt4",
          "text": "Các cụm từ quảng cáo như GIẢM GIÁ SỐC, MIỄN PHÍ VẬN CHUYỂN"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 62 quy định: Tránh VIẾT HOA tất cả các chữ cái, TRỪ tên thương hiệu như ZARA, ASUS.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_024",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Theo bảng công thức đặt tên chi tiết theo ngành hàng (Slide 66), tên sản phẩm 'Sạc dự phòng Xiaomi Gen 2C 20000MAH/2C' tuân theo cấu trúc chuẩn của nhóm hàng Pin/sạc dự phòng như thế nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Tên Shop + Giá bán + Dung lượng pin"
        },
        {
          "id": "opt2",
          "text": "Thương hiệu + Màu sắc + Giới tính"
        },
        {
          "id": "opt3",
          "text": "Loại + Kích thước màn hình + Loại CPU"
        },
        {
          "id": "opt4",
          "text": "Loại + Thương hiệu + Model + Dung lượng pin đo bằng mAh"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 66 quy định cấu trúc cho Pin/sạc dự phòng: Loại + Thương hiệu + Model + Dung lượng pin đo bằng mAh.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_025",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Theo Slide 66, khi đăng bán 'Ốp điện thoại' trên Shopee, cấu trúc tên sản phẩm chuẩn cần bao gồm những thành phần nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Loại + Thương hiệu ốp lưng + Chất liệu ốp lưng + Loại sản phẩm + [cho] + Sản phẩm tương thích + (Màu sắc)"
        },
        {
          "id": "opt2",
          "text": "Loại + Dung lượng RAM + Bộ nhớ trong"
        },
        {
          "id": "opt3",
          "text": "Chỉ cần ghi 'Ốp điện thoại đẹp giá rẻ'"
        },
        {
          "id": "opt4",
          "text": "Loại + Trọng lượng tính bằng kg + Hạn sử dụng"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Ví dụ chuẩn Slide 66: 'Ốp điện thoại ESR bằng nhựa TPU trong suốt cho iPhone 12 mini/12/12 Pro/12 Pro Max'.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_026",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Khi viết Mô tả sản phẩm trên Shopee (Slide 67), ba nhóm nội dung cốt lõi cần đưa vào và một nội dung BỊ CẤM tuyệt đối là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Cần có: tên đối thủ cạnh tranh; BỊ CẤM: hướng dẫn sử dụng"
        },
        {
          "id": "opt2",
          "text": "Cần có: số điện thoại Zalo và link Facebook; BỊ CẤM: thông số kỹ thuật"
        },
        {
          "id": "opt3",
          "text": "Cần có: từ khóa fake/nhái; BỊ CẤM: chế độ bảo hành"
        },
        {
          "id": "opt4",
          "text": "Cần có: thông số kỹ thuật, công dụng & lợi ích, chế độ bảo hành; BỊ CẤM: số điện thoại và thông tin liên lạc dẫn người dùng tới website khác"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 67 yêu cầu mô tả đầy đủ thông số kỹ thuật, công dụng/lợi ích, bảo hành (và liệt kê đủ từng món nếu là Combo), đồng thời cấm chèn SĐT hay thông tin dẫn khách ra website ngoài.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_027",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Theo bảng từ khóa Hợp lệ và Không hợp lệ trên Shopee (Slide 69), khi viết mô tả cho sản phẩm sức khỏe/sắc đẹp, cụm từ nào sau đây là HỢP LỆ?",
      "options": [
        {
          "id": "opt1",
          "text": "'Diệt virus', 'Chữa bệnh dứt điểm', 'Nâng ngực'"
        },
        {
          "id": "opt2",
          "text": "'Hỗ trợ giảm cân', 'Ngăn ngừa rụng tóc', 'Hỗ trợ điều trị', 'Giảm thiểu'"
        },
        {
          "id": "opt3",
          "text": "'Giảm cân', 'Chống rụng tóc', 'Trị', 'Loại bỏ gàu vĩnh viễn'"
        },
        {
          "id": "opt4",
          "text": "'Gây tê', 'Tetracycline', 'Không tiết mồ hôi'"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 69 quy định rất rõ cách thay thế từ bị cấm: Diệt virus → Ngăn ngừa virus; Chữa → Hỗ trợ chữa trị; Giảm cân → Hỗ trợ giảm cân; Chống rụng tóc → Ngăn ngừa rụng tóc; Trị → Hỗ trợ điều trị; Loại bỏ → Giảm thiểu; và KHÔNG SỬ DỤNG các từ Tê, Gây tê, Tetracycline.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_028",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo bảng từ khóa bị cấm trên Slide 69, ba từ khóa nào được đánh dấu 'KHÔNG SỬ DỤNG' hoàn toàn trong mô tả sản phẩm trên Shopee?",
      "options": [
        {
          "id": "opt1",
          "text": "Săn chắc, Giảm thiểu, Ngăn ngừa gàu"
        },
        {
          "id": "opt2",
          "text": "Combo, Chính hãng, Bảo hành"
        },
        {
          "id": "opt3",
          "text": "Tetracycline, Tê, Gây tê"
        },
        {
          "id": "opt4",
          "text": "Chất liệu, Kích thước, Trọng lượng"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 69 ghi rõ 3 từ khóa tuyệt đối 'KHÔNG SỬ DỤNG' là Tetracycline, Tê và Gây tê.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_029",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Slide 85 về 'Chương Trình Khuyến Mãi Cùng Shopee', shop sẽ KHÔNG thể đăng ký tham gia chương trình khi có từ bao nhiêu điểm Sao Quả Tạ trở lên?",
      "options": [
        {
          "id": "opt1",
          "text": "≥ 1 điểm Sao Quả Tạ"
        },
        {
          "id": "opt2",
          "text": "Điểm Sao Quả Tạ không ảnh hưởng đến việc đăng ký chương trình Shopee"
        },
        {
          "id": "opt3",
          "text": "≥ 10 điểm Sao Quả Tạ"
        },
        {
          "id": "opt4",
          "text": "≥ 3 điểm Sao Quả Tạ"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 85 nêu các trường hợp không thể đăng ký Chương trình của Shopee: đã quá thời gian đăng ký, shop có ≥ 3 điểm Sao Quả Tạ, hoặc không đạt điều kiện riêng (nhóm người bán, thời gian chuẩn bị hàng TB, đánh giá shop, tỷ lệ hàng đặt trước).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_030",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Vì sao giảng viên khuyên các shop mới lập nên tích cực tham gia các 'Chương trình của Shopee' (Slide 84)?",
      "options": [
        {
          "id": "opt1",
          "text": "Để không phải tự đóng gói sản phẩm"
        },
        {
          "id": "opt2",
          "text": "Để được Shopee miễn toàn bộ thuế doanh thu"
        },
        {
          "id": "opt3",
          "text": "Để vừa tiết kiệm chi phí quảng cáo vừa có thêm lượng truy cập (traffic) miễn phí trên sàn"
        },
        {
          "id": "opt4",
          "text": "Để được phép tăng giá bán gấp đôi giá niêm yết"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 84 nhấn mạnh shop mới lập nên tận dụng Chương trình của Shopee để có traffic miễn phí và giảm gánh nặng chi phí quảng cáo.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_031",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong công cụ 'Chương Trình Của Shop' (Slide 88), vì sao một sản phẩm tự tạo giảm giá quá sâu trên Shopee có thể bị hệ thống khóa theo Điều 7 Nghị định 81/2018/NĐ-CP và NĐ 128/2024/NĐ-CP?",
      "options": [
        {
          "id": "opt1",
          "text": "Vì pháp luật cấm mọi hình thức giảm giá quá 10%"
        },
        {
          "id": "opt2",
          "text": "Vì mức giảm giá tối đa đối với khuyến mại thông thường không được vượt quá 50% giá ngay trước thời gian khuyến mãi (chỉ chương trình khuyến mại tập trung do cơ quan nhà nước tổ chức mới được giảm tối đa 100%)"
        },
        {
          "id": "opt3",
          "text": "Vì chương trình của shop chỉ áp dụng cho hàng đặt trước"
        },
        {
          "id": "opt4",
          "text": "Vì Shopee chỉ cho phép giảm giá theo số tiền lẻ"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 88 trích dẫn NĐ 81/2018/NĐ-CP và cập nhật NĐ 128/2024/NĐ-CP: trần giảm giá thông thường là 50%; chương trình khuyến mại tập trung do cơ quan nhà nước tổ chức được giảm tối đa 100%.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_032",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Slide 88, tính năng 'Tin nhắn Quảng bá' (Broadcast) trên Shopee hiện được mở tự động cho nhóm Shop nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Các shop đang có từ 6 điểm Sao Quả Tạ trở lên"
        },
        {
          "id": "opt2",
          "text": "Chỉ dành riêng cho người mua cá nhân"
        },
        {
          "id": "opt3",
          "text": "Tất cả mọi shop mới tạo chưa có đơn hàng nào"
        },
        {
          "id": "opt4",
          "text": "Shopee Mall, Shop Yêu thích + và các Shop đang được hỗ trợ bởi nhân viên ngành hàng"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 88 lưu ý Tin nhắn Quảng bá hiện mở tự động cho Shopee Mall, Shop Yêu thích + và Shop được nhân viên ngành hàng hỗ trợ.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_033",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Công cụ 'Combo Khuyến Mãi' trên Shopee (Slide 89) cung cấp 3 loại thiết lập ưu đãi nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Đấu giá ngược, Quay số trúng thưởng, và Tặng mã thẻ cào"
        },
        {
          "id": "opt2",
          "text": "Miễn phí vận chuyển, Tặng Xu, và Quảng cáo tìm kiếm"
        },
        {
          "id": "opt3",
          "text": "Giảm giá theo %, Giảm theo số tiền, và Giảm giá đặc biệt (đồng giá tổng combo)"
        },
        {
          "id": "opt4",
          "text": "Chỉ có duy nhất 1 loại là Giảm giá theo %"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 89 liệt kê 3 loại Combo Khuyến Mãi: (1) Giảm theo % (mua 3 giảm 10%), (2) Giảm theo số tiền (mua 3 giảm 10.000đ, số tiền giảm phải nhỏ hơn tổng giá trị combo), (3) Giảm giá đặc biệt (mua 3 với tổng 30.000đ, phải thấp hơn tổng giá gốc).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_034",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Mục tiêu kinh doanh quan trọng nhất của hai công cụ 'Combo Khuyến Mãi' và 'Mua Kèm Deal Sốc' (Slide 89–90) là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Thay thế hoàn toàn chức năng quản lý tồn kho"
        },
        {
          "id": "opt2",
          "text": "Giảm số lượng sản phẩm trên mỗi đơn hàng xuống còn 1 món"
        },
        {
          "id": "opt3",
          "text": "Kích thích khách hàng mua nhiều sản phẩm hơn trong cùng một lần thanh toán để tăng giá trị trung bình đơn hàng (AOV)"
        },
        {
          "id": "opt4",
          "text": "Tăng thời gian chuẩn bị hàng"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Combo Khuyến Mãi và Mua Kèm Deal Sốc là các công cụ bán chéo/bán kèm (cross-sell/bundle) giúp nâng cao AOV và tối ưu chi phí vận chuyển/đóng gói trên mỗi đơn.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_035",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong công cụ 'Ưu Đãi Follower' trên Shopee (Slide 96), nếu Shop đang phát Livestream thì cửa sổ mã giảm giá khuyến khích theo dõi Shop sẽ tự động xuất hiện sau bao nhiêu giây kể từ khi Người mua vào xem live?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ hiện sau khi kết thúc buổi livestream"
        },
        {
          "id": "opt2",
          "text": "Sau 10 phút"
        },
        {
          "id": "opt3",
          "text": "Sau 10 giây"
        },
        {
          "id": "opt4",
          "text": "Sau 1 giờ"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 96 nêu 2 cách nhận Ưu Đãi Follower: (1) Chọn Theo dõi ngay tại cửa sổ mã giảm giá trên Livestream (xuất hiện sau 10 giây xem live), (2) Chọn Theo dõi tại hồ sơ Shop.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_036",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Slide 97, Gói 'Voucher Xtra' trên Shopee được nâng cấp từ gói dịch vụ nào trước đây và mang lại cơ chế gì cho người mua?",
      "options": [
        {
          "id": "opt1",
          "text": "Nâng cấp từ Quảng cáo Shop; hiển thị trên trang chủ Google"
        },
        {
          "id": "opt2",
          "text": "Nâng cấp từ Trợ lý Chat; tự động trả lời bình luận"
        },
        {
          "id": "opt3",
          "text": "Nâng cấp từ Gói Hoàn Xu Xtra; cho phép Người mua sử dụng voucher giảm trực tiếp khi thanh toán tại Shop"
        },
        {
          "id": "opt4",
          "text": "Nâng cấp từ Gói FBS; miễn phí lưu kho 100%"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 97 giải thích Gói Voucher Xtra được nâng cấp từ Gói Hoàn Xu Xtra, giúp khách áp mã giảm trực tiếp để đẩy đơn nhanh.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_037",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "HARD",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Theo ví dụ bảng tính trên Slide 97 (từ 15/09 khi Shop tham gia đồng thời combo Voucher Xtra 3% và Content Xtra 3%): Một đơn hàng gồm SP A 100.000đ (từ Livestream), SP B 100.000đ (không từ Live/Video), SP C 100.000đ (từ Video). Phí dịch vụ VCX và ContentX cho từng sản phẩm được tính thế nào?",
      "options": [
        {
          "id": "opt1",
          "text": "SP A và SP C chỉ tính phí ContentX (3.000đ mỗi SP, miễn phí VCX); SP B chỉ tính phí VCX (3.000đ) ⇒ Tổng phí combo = 9.000đ (không bị thu trùng 2 lần)"
        },
        {
          "id": "opt2",
          "text": "Cả 3 sản phẩm đều bị thu đồng thời cả 3% VCX và 3% ContentX ⇒ Tổng phí 18.000đ"
        },
        {
          "id": "opt3",
          "text": "Miễn phí cả VCX lẫn ContentX cho toàn bộ đơn hàng ⇒ Tổng phí 0đ"
        },
        {
          "id": "opt4",
          "text": "Chỉ thu phí trên SP B, miễn hoàn toàn cho SP A và SP C ⇒ Tổng phí 3.000đ"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 97 nêu rõ chính sách chống thu trùng: tham gia đồng thời VCX & ContentX sẽ không tính phí VCX trên các sản phẩm phát sinh từ Livestream và Video (chỉ tính ContentX 3%).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_038",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong công cụ 'Quảng cáo Livestream' trên Shopee (Slide 103), chi phí quảng cáo được tính theo mô hình nào và thời gian tính phí được áp dụng ra sao?",
      "options": [
        {
          "id": "opt1",
          "text": "Tính cố định 10 triệu đồng/giờ bất kể có bao nhiêu lượt hiển thị"
        },
        {
          "id": "opt2",
          "text": "Tính theo CPM (chi phí cho 1.000 lượt hiển thị) và chỉ tính phí trong khoảng thời gian buổi livestream thực tế diễn ra trùng với lịch đã thiết lập"
        },
        {
          "id": "opt3",
          "text": "Tính theo từng đơn hàng thành công (CPO) và tính phí cả khi shop không mở livestream"
        },
        {
          "id": "opt4",
          "text": "Hoàn toàn miễn phí cho mọi gian hàng"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 103 ví dụ: đặt lịch 15h–17h nhưng thực tế live từ 16h–17h thì chỉ tính phí trong khung 16h–17h, và đơn vị tính phí là CPM.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_039",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Để được mở tính năng 'Quảng cáo Tìm Kiếm Shop' (Quảng cáo Shop, Slide 105), gian hàng trên Shopee cần đáp ứng hai điều kiện tối thiểu nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Phải là Shopee Mall và có ít nhất 100 nhân viên"
        },
        {
          "id": "opt2",
          "text": "Chỉ cần tạo tài khoản mới chưa cần đăng sản phẩm nào"
        },
        {
          "id": "opt3",
          "text": "Có tối thiểu 1.000 đánh giá và 500 sản phẩm"
        },
        {
          "id": "opt4",
          "text": "Có tối thiểu 10 đánh giá đơn hàng và có ít nhất 4 sản phẩm đang hoạt động trong cửa hàng"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 105 nêu rõ: Quảng cáo Tìm Kiếm Shop mở tự động cho người bán được chọn có tối thiểu 10 đánh giá đơn hàng và 4 danh sách sản phẩm đang hoạt động; vị trí hiển thị ở đầu trang kết quả Tìm kiếm và trong Trò chơi Trái cây.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_040",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Quy trình 'Marketing Liên kết tại Shopee' (Shopee Affiliate, Slide 107) diễn ra theo đúng thứ tự 5 bước nào sau đây?",
      "options": [
        {
          "id": "opt1",
          "text": "Đối tác mua toàn bộ hàng của shop → Tự giao hàng → Không cần qua nền tảng Shopee"
        },
        {
          "id": "opt2",
          "text": "Người bán trả hoa hồng trước → Khách hàng tự tạo nội dung → Sàn xóa lịch sử giao dịch"
        },
        {
          "id": "opt3",
          "text": "Người bán cài đặt chiến dịch → Đối tác tiếp thị nhận ưu đãi & tạo nội dung → Người mua nhấp link & mua hàng → Nền tảng ghi lại giao dịch → Người bán trả hoa hồng cho giao dịch thành công hợp lệ"
        },
        {
          "id": "opt4",
          "text": "Người mua cài đặt chiến dịch → Người bán nhấp link → Trả hoa hồng ngay cả khi đơn bị hủy"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 107 mô tả 5 bước khép kín của Affiliate Shopee, và chỉ trả hoa hồng cho các giao dịch thành công, hợp lệ.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_041",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Khi sử dụng người nổi tiếng/KOC để quảng cáo có trả phí (Slide 107), nguyên tắc đạo đức và trách nhiệm kinh doanh mà Người bán phải tuân thủ là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Không cần xác thực danh tính của người tiếp thị liên kết"
        },
        {
          "id": "opt2",
          "text": "Bắt buộc giấu kín việc trả tiền để khách hàng tưởng là review tự nhiên"
        },
        {
          "id": "opt3",
          "text": "Thổi phồng công dụng sản phẩm vượt xa thực tế để chốt đơn nhanh"
        },
        {
          "id": "opt4",
          "text": "Cần thể hiện rõ đây là nội dung quảng cáo và tư vấn trung thực, không vì muốn bán nhiều mà tư vấn thái quá"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 107 nhấn mạnh tính minh bạch quảng cáo, tư vấn trung thực và tuân thủ Luật TMĐT 2025 (Điều 25, 26) về xác thực danh tính người tiếp thị liên kết.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_042",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo quy định về 'Tiêu đề Livestream' trên Shopee (Slide 110), độ dài tối đa cho phép của tiêu đề livestream là bao nhiêu ký tự?",
      "options": [
        {
          "id": "opt1",
          "text": "Dưới 10 ký tự"
        },
        {
          "id": "opt2",
          "text": "Không giới hạn độ dài"
        },
        {
          "id": "opt3",
          "text": "Dưới 60 ký tự (tiếng Việt có dấu, rõ ràng, không từ thô tục, không số điện thoại, không chỉ chứa icon)"
        },
        {
          "id": "opt4",
          "text": "Tối đa 500 ký tự"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 110 quy định tiêu đề livestream phải dưới 60 ký tự, tiếng Việt có dấu, không SĐT, không chỉ chứa icon; nếu vi phạm livestream sẽ bị tắt.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_043",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Hành vi nào sau đây trong buổi Shopee Live sẽ bị xem là 'Không tương tác với người xem quá lâu' và bị tắt livestream (Slide 109)?",
      "options": [
        {
          "id": "opt1",
          "text": "Tung mã giảm giá dành riêng cho người xem livestream"
        },
        {
          "id": "opt2",
          "text": "Để màn hình tĩnh không có âm thanh tương tác, hoặc phát lặp đi lặp lại một đoạn video quảng cáo ngắn mà không có tương tác bán hàng trực tiếp"
        },
        {
          "id": "opt3",
          "text": "Giới thiệu chi tiết công dụng sản phẩm và trả lời câu hỏi ở khung bình luận"
        },
        {
          "id": "opt4",
          "text": "Ghim sản phẩm đúng với nội dung đang giới thiệu vào giỏ hàng"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 109 nêu rõ màn hình tĩnh không âm thanh hoặc chiếu lặp lại đoạn video ngắn không tương tác trực tiếp sẽ bị tắt livestream.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_044",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo quy định Shopee Live (Slide 109–110), hành vi nào sau đây KHÔNG CHỈ bị tắt livestream mà còn có nguy cơ bị KHÓA QUYỀN SỬ DỤNG tính năng livestream nếu vi phạm nhiều lần?",
      "options": [
        {
          "id": "opt1",
          "text": "Cắt clip highlight sau khi kết thúc buổi live để đăng lại"
        },
        {
          "id": "opt2",
          "text": "Nhờ 1 nhân sự vận hành đứng ngoài khung hình hỗ trợ ghim sản phẩm và tung voucher"
        },
        {
          "id": "opt3",
          "text": "Phát trùng lặp 1 nội dung trên nhiều tài khoản, quảng cáo dẫn khách ra giao dịch ngoài Shopee, bán hàng giả/nhái, hàng cấm hoặc hàng không rõ nguồn gốc"
        },
        {
          "id": "opt4",
          "text": "Đặt thêm sản phẩm vào giỏ hàng ngay trong lúc đang livestream"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 110 quy định các vi phạm nặng (trùng lặp nhiều TK, dẫn giao dịch ngoài sàn, hàng giả/nhái, vi phạm pháp luật, không rõ nguồn gốc) sẽ bị tắt live và khóa quyền dùng tính năng.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_045",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong quy trình vận hành một phiên livestream bán hàng (Slide 111), hai vai trò phối hợp chính ở giai đoạn 'TRONG LIVE' là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Người live (giới thiệu, demo, trả lời câu hỏi) và Người vận hành (ghim sản phẩm, tung voucher, theo dõi bình luận)"
        },
        {
          "id": "opt2",
          "text": "Shipper giao hàng và nhân viên kiểm toán"
        },
        {
          "id": "opt3",
          "text": "Kế toán trưởng và bảo vệ tòa nhà"
        },
        {
          "id": "opt4",
          "text": "Chỉ cần bật camera để đó, không cần người điều phối"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 111 chia 3 giai đoạn: TRƯỚC LIVE (chọn SP, kịch bản, ưu đãi, kiểm tồn kho, thiết bị, báo lịch), TRONG LIVE (người live + người vận hành), SAU LIVE (xác nhận & đóng gói đúng hạn, cắt clip, xem số liệu).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_046",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong 4 nhóm chỉ số đo hiệu quả một phiên livestream (Slide 112: Thu hút – Tương tác – Bán hàng – Logistics), hai công thức thuộc nhóm 'Bán hàng' là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Số người xem cùng lúc cao nhất và Thời gian xem trung bình"
        },
        {
          "id": "opt2",
          "text": "Tỷ lệ nhấp sản phẩm = Lượt nhấp / Lượt xem; và Tỷ lệ chuyển đổi = Đơn hàng / Người xem (cùng Doanh thu mỗi giờ live)"
        },
        {
          "id": "opt3",
          "text": "Số lượt thả tim / Số giờ ngủ; và Phí lưu kho / Số bình luận"
        },
        {
          "id": "opt4",
          "text": "Tỷ lệ hủy/hoàn của đơn hàng từ live"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 112 chia 4 nhóm rõ ràng: Thu hút (lượt xem, peak viewers, thời gian xem TB), Tương tác (bình luận, tim, chia sẻ), Bán hàng (tỷ lệ nhấp SP, tỷ lệ chuyển đổi, doanh thu/giờ live), Logistics (tỷ lệ hủy/hoàn đơn từ live).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_047",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Khi chọn KOC hợp tác bán hàng (Slide 113), tiêu chí nào sau đây quan trọng hơn việc chỉ nhìn vào con số tổng lượt theo dõi (follower) bề nổi?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ cần KOC có số lượng follower cao nhất dù tệp khán giả không liên quan sản phẩm"
        },
        {
          "id": "opt2",
          "text": "Chọn KOC yêu cầu gửi thật nhiều mẫu thử mà không cần theo dõi đơn hàng"
        },
        {
          "id": "opt3",
          "text": "Chọn KOC không cần xác thực danh tính để làm nhanh hơn"
        },
        {
          "id": "opt4",
          "text": "Tệp người xem trùng khách mục tiêu, mức độ tương tác thật, từng bán tốt ngành hàng tương tự và không có lịch sử vi phạm"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 113 nhấn mạnh 4 tiêu chí chọn KOC: tệp người xem đúng khách mục tiêu, tương tác thật (không chỉ nhìn follower), lịch sử bán tốt ngành hàng tương tự và không vi phạm.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_048",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Luật TMĐT 2025 (có hiệu lực từ 01/7/2026) trình bày trên Slide 114, trách nhiệm của 'Người bán' (Điều 23) đối với phiên livestream là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Cung cấp cho người livestream giấy tờ chứng minh đủ điều kiện kinh doanh & chất lượng hàng hóa; với hàng phải xác nhận nội dung quảng cáo phải gửi văn bản xác nhận cho sàn và người live trước khi live"
        },
        {
          "id": "opt2",
          "text": "Người bán không chịu trách nhiệm pháp lý nếu thuê KOC bên ngoài livestream"
        },
        {
          "id": "opt3",
          "text": "Chỉ cần gửi hình ảnh sản phẩm cho người live mà không cần chứng từ chất lượng"
        },
        {
          "id": "opt4",
          "text": "Người bán được quyền tự ý xóa quy định của sàn"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Điều 23 Luật TMĐT 2025 buộc Người bán cung cấp đầy đủ giấy tờ chứng minh điều kiện kinh doanh, chất lượng hàng và văn bản xác nhận nội dung quảng cáo (nếu thuộc diện bắt buộc) trước khi live.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_049",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Luật TMĐT 2025 (Điều 24, Slide 114), 'Người livestream' phải làm gì nếu Người bán không cung cấp đầy đủ giấy tờ chứng minh hợp pháp về hàng hóa?",
      "options": [
        {
          "id": "opt1",
          "text": "Đổi sang tài khoản ẩn danh không xác thực để live"
        },
        {
          "id": "opt2",
          "text": "Tự tạo giấy tờ giả để tiếp tục bán hàng"
        },
        {
          "id": "opt3",
          "text": "Từ chối bán/quảng bá sản phẩm đó (và dừng live ngay khi phát hiện vi phạm)"
        },
        {
          "id": "opt4",
          "text": "Vẫn tiếp tục livestream bình thường và nói rằng mình chỉ đọc theo kịch bản"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Điều 24 Luật TMĐT 2025 quy định Người livestream phải xác thực danh tính qua sàn, từ chối bán khi người bán không cung cấp giấy tờ, không đưa thông tin sai lệch và dừng live ngay khi phát hiện vi phạm.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_050",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Điều 22 khoản 6 Luật TMĐT 2025 (Slide 114), sàn TMĐT buộc phải DỪNG LIVESTREAM trong 3 trường hợp nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Sàn TMĐT không có quyền dừng bất kỳ buổi livestream nào"
        },
        {
          "id": "opt2",
          "text": "(1) Livestream vào buổi tối; (2) Có 2 người cùng dẫn; (3) Tặng nhiều mã giảm giá"
        },
        {
          "id": "opt3",
          "text": "(1) Buổi live có ít hơn 50 người xem; (2) Giá sản phẩm trên 500.000đ; (3) Không có nhạc nền"
        },
        {
          "id": "opt4",
          "text": "(1) Nội dung vi phạm pháp luật/thuần phong mỹ tục; (2) Bán hàng cấm/tạm ngừng lưu hành/cấm quảng cáo; (3) Hàng phải xác nhận nội dung quảng cáo mà chưa được xác nhận"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Điều 22 khoản 6 Luật TMĐT 2025 quy định rõ 3 trường hợp nền tảng buộc phải dừng phát trực tiếp ngay lập tức.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_051",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo chương trình 'Xu thưởng Đánh giá' của Shopee (Slide 117), một bài đánh giá chất lượng cao cần đáp ứng tiêu chuẩn tối thiểu nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ cần bấm chọn 5 sao mà không cần viết nội dung"
        },
        {
          "id": "opt2",
          "text": "Chỉ cần gõ 1 chữ 'Ok' không cần hình ảnh"
        },
        {
          "id": "opt3",
          "text": "Ít nhất 500 ký tự và 10 video"
        },
        {
          "id": "opt4",
          "text": "Ít nhất 50 ký tự + 1 hình ảnh + 1 video rõ nét"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 117 quy định đánh giá chất lượng gồm ít nhất 50 ký tự + 1 hình ảnh + 1 video rõ nét.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_052",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo bảng tổng Xu thưởng trên Slide 117, nếu Người mua viết bài đánh giá có ít nhất 50 ký tự kèm CẢ ảnh và video tại shop có bật Xu thưởng Đánh giá (100 xu của Shop), tổng số Xu Người mua nhận được là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "100 xu"
        },
        {
          "id": "opt2",
          "text": "200 xu (100 xu từ Shopee + 100 xu từ Shop)"
        },
        {
          "id": "opt3",
          "text": "1.000 xu"
        },
        {
          "id": "opt4",
          "text": "300 xu (200 xu từ Shopee + 100 xu từ Shop)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Đánh giá ≥50 ký tự + ảnh HOẶC video: 100 xu Shopee + 100 xu Shop = 200 xu; Đánh giá ≥50 ký tự + ảnh VÀ video: 200 xu Shopee + 100 xu Shop = 300 xu.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_053",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo nghiên cứu nội bộ của Shopee trích dẫn trên Slide 117, việc có ít nhất 20 đánh giá chất lượng cao cho mỗi sản phẩm giúp Người bán tăng tỷ lệ chuyển đổi đơn hàng lên tới bao nhiêu %?",
      "options": [
        {
          "id": "opt1",
          "text": "Tăng tới 25%"
        },
        {
          "id": "opt2",
          "text": "Tăng tới 200%"
        },
        {
          "id": "opt3",
          "text": "Tăng tới 2%"
        },
        {
          "id": "opt4",
          "text": "Không làm thay đổi tỷ lệ chuyển đổi"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 117 nêu nghiên cứu nội bộ Shopee: có ≥ 20 đánh giá chất lượng cao cho mỗi sản phẩm giúp tăng tới 25% tỷ lệ chuyển đổi đơn hàng.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_054",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong công cụ 'Giải Thưởng Của Shop' trên Shopee (Slide 121), loại trò chơi duy nhất Người bán có thể tạo là gì và Người mua có tối đa bao nhiêu lượt chơi mỗi ngày?",
      "options": [
        {
          "id": "opt1",
          "text": "Vòng quay may mắn; tối đa 4 lượt chơi/ngày (và được cộng thêm 1 lượt khi chia sẻ Game)"
        },
        {
          "id": "opt2",
          "text": "Người bán có thể chạy đồng thời 5 game khác nhau cùng lúc"
        },
        {
          "id": "opt3",
          "text": "Bắn cá đổi thưởng; tối đa 50 lượt chơi/ngày"
        },
        {
          "id": "opt4",
          "text": "Cờ vua trực tuyến; 1 lượt/tháng"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 121 nêu rõ: chỉ tạo được 1 loại game là Vòng quay may mắn, chỉ chạy 1 game tại một thời điểm, người mua có tối đa 4 lượt/ngày + 1 lượt khi chia sẻ.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_055",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Quy định về số lượng sản phẩm và số bộ sưu tập trong công cụ 'Top Sản Phẩm Nổi Bật' trên Shopee (Slide 122) là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Mỗi bộ sưu tập gồm 50 sản phẩm; hiển thị cùng lúc cả 10 bộ sưu tập"
        },
        {
          "id": "opt2",
          "text": "Chỉ được chọn tối đa 2 sản phẩm và không thể thay đổi sau khi tạo"
        },
        {
          "id": "opt3",
          "text": "Mỗi bộ sưu tập gồm 4–8 sản phẩm; tạo tối đa 10 bộ sưu tập nhưng chỉ duy nhất 1 bộ sưu tập được hiển thị mỗi lần"
        },
        {
          "id": "opt4",
          "text": "Chỉ hiển thị trên máy tính, không hiển thị khi xem chi tiết sản phẩm"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 122 quy định: mỗi bộ sưu tập 4–8 sản phẩm, tối đa 10 bộ sưu tập, chỉ hiển thị 1 bộ sưu tập tại một thời điểm và ảnh thu nhỏ lấy từ chính ảnh bìa sản phẩm.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_056",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong vòng đời một đơn hàng trên Shopee (Slide 127), bốn trạng thái thuận chiều cơ bản đi theo đúng thứ tự nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Đang giao → Chờ xác nhận → Đã giao → Chờ lấy hàng"
        },
        {
          "id": "opt2",
          "text": "Chờ lấy hàng → Đã giao → Chờ xác nhận → Đang giao"
        },
        {
          "id": "opt3",
          "text": "Đã giao → Đang giao → Chờ lấy hàng → Chờ xác nhận"
        },
        {
          "id": "opt4",
          "text": "Chờ xác nhận → Chờ lấy hàng → Đang giao → Đã giao"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Luồng thuận của đơn hàng trên Shopee gồm 4 trạng thái: Chờ xác nhận → Chờ lấy hàng → Đang giao → Đã giao; các nhánh ngoại lệ gồm Đơn hủy, Giao không thành công và Trả hàng/Hoàn tiền.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_057",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong vòng đời đơn hàng (Slide 127), dòng hàng ngược (Reverse Logistics) bao gồm chuỗi thao tác nào khi phát sinh 'Giao không thành công' hoặc 'Trả hàng/Hoàn tiền'?",
      "options": [
        {
          "id": "opt1",
          "text": "Vứt bỏ toàn bộ hàng hoàn mà không cần kiểm tra"
        },
        {
          "id": "opt2",
          "text": "Tự động giao lại cho một khách hàng ngẫu nhiên khác mà không cần mở kiện"
        },
        {
          "id": "opt3",
          "text": "Nhận hàng hoàn về shop → kiểm tra tình trạng hàng hoàn → nhập lại kho (nếu còn tốt) hoặc gửi khiếu nại bồi thường (nếu hư hỏng/thiếu mất)"
        },
        {
          "id": "opt4",
          "text": "Xóa toàn bộ đơn hàng khỏi lịch sử bán hàng"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 127 & 137 mô tả quy trình dòng hàng ngược: theo dõi kiện hàng đang trả về → kiểm hàng hoàn → nhập lại kho hoặc khiếu nại bồi thường với Shopee.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_058",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo lưu ý về 'Phiếu giao hàng' trên Shopee (Slide 131), vì sao người bán nên in 2 bản Phiếu gửi hàng và hai ngành hàng nào sẽ bị thay đổi/ẩn tên sản phẩm trên phiếu?",
      "options": [
        {
          "id": "opt1",
          "text": "Không cần in mã vạch; ngành hàng Thời trang bị ẩn tên"
        },
        {
          "id": "opt2",
          "text": "Dán 1 bản lên kiện hàng (rõ mã vận đơn, mã vạch) và giữ lại 1 bản làm chứng từ giao nhận; ngành hàng Vệ sinh phụ nữ và Hỗ trợ tình dục sẽ bị thay đổi tên sản phẩm trên phiếu"
        },
        {
          "id": "opt3",
          "text": "Dán cả 2 bản lên cùng một mặt hộp; ngành hàng Điện tử và Sách bị ẩn tên"
        },
        {
          "id": "opt4",
          "text": "In 2 bản để gửi 1 bản cho cơ quan thuế ngay trong ngày"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 131 hướng dẫn in 2 bản Phiếu gửi hàng (1 dán lên kiện, 1 lưu chứng từ giao nhận) và lưu ý đặc biệt cho ngành Vệ sinh phụ nữ và Hỗ trợ tình dục để đảm bảo riêng tư.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_059",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo quy định về 'Đơn hủy' trên Shopee (Slide 134), hệ thống sẽ tự động hủy đơn hàng trong trường hợp nào sau đây?",
      "options": [
        {
          "id": "opt1",
          "text": "Đơn chưa được giao cho ĐVVC khi đã quá thời hạn giao hàng, hoặc Người bán không phản hồi yêu cầu hủy đơn của Người mua trong vòng 2 ngày"
        },
        {
          "id": "opt2",
          "text": "Người bán đã bấm xác nhận đơn trong vòng 1 giờ"
        },
        {
          "id": "opt3",
          "text": "Đơn hàng có sử dụng mã giảm giá của Shop"
        },
        {
          "id": "opt4",
          "text": "Khách hàng thanh toán bằng Ví ShopeePay"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 134 nêu rõ 2 trường hợp hệ thống tự động hủy: quá hạn bàn giao cho ĐVVC hoặc shop không phản hồi yêu cầu hủy đơn của khách trong 2 ngày.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_060",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Slide 136, thời hạn để Người mua nhấn yêu cầu 'Trả hàng/Hoàn tiền' kể từ khi đơn giao thành công (theo mốc chuẩn trong bài giảng) là bao lâu đối với Shopee Mall và shop thường?",
      "options": [
        {
          "id": "opt1",
          "text": "Cả hai đều không cho phép trả hàng sau khi đã giao"
        },
        {
          "id": "opt2",
          "text": "Shopee Mall: 1 ngày; Shop thường: 7 ngày"
        },
        {
          "id": "opt3",
          "text": "Shopee Mall: 7 ngày; Không thuộc Shopee Mall (shop thường): 3 ngày"
        },
        {
          "id": "opt4",
          "text": "Shopee Mall: 30 ngày; Shop thường: 15 ngày"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 136 ghi rõ: Shopee Mall là 7 ngày kể từ khi giao thành công; shop không thuộc Mall là 3 ngày (kèm lưu ý thời hạn có thể cập nhật trên help.shopee.vn).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_061",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong quy trình xử lý 'Giao không thành công' (Slide 137), nếu kiện hàng rơi vào trạng thái 'Trả hàng không thành công' (ĐVVC không giao lại được cho shop), người bán có bao nhiêu ngày để liên hệ ĐVVC nhận lại trước khi kiện hàng bị tiêu hủy?",
      "options": [
        {
          "id": "opt1",
          "text": "90 ngày cho mọi loại đơn"
        },
        {
          "id": "opt2",
          "text": "7 ngày cho đơn thường và 30 ngày cho đơn Hỏa tốc"
        },
        {
          "id": "opt3",
          "text": "3 ngày đối với đơn thường và 1 ngày đối với đơn Hỏa tốc"
        },
        {
          "id": "opt4",
          "text": "30 ngày đối với đơn thường và 21 ngày đối với đơn Hỏa tốc"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 137 nêu rõ: liên hệ ĐVVC trong vòng 30 ngày (riêng đơn Hỏa tốc là 21 ngày) để nhận lại hàng hoàn; quá hạn kiện hàng sẽ bị tiêu hủy.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_062",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo lưu ý ở cuối Slide 137, thời hạn để Người bán gửi khiếu nại lên Shopee đối với đơn giao không thành công bị bể vỡ/thiếu hàng và bị sai trạng thái lần lượt là bao lâu?",
      "options": [
        {
          "id": "opt1",
          "text": "Trong vòng 3 ngày đối với đơn bể vỡ hoặc thiếu/mất hàng; trong vòng 7 ngày đối với đơn sai trạng thái (kể từ ngày cập nhật trạng thái)"
        },
        {
          "id": "opt2",
          "text": "Không giới hạn thời gian khiếu nại"
        },
        {
          "id": "opt3",
          "text": "Trong vòng 24 giờ cho mọi loại khiếu nại"
        },
        {
          "id": "opt4",
          "text": "Trong vòng 30 ngày đối với bể vỡ và 60 ngày đối với sai trạng thái"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 137 quy định chặt chẽ mốc thời gian khiếu nại: 3 ngày cho bể vỡ/thiếu mất hàng, 7 ngày cho sai trạng thái.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_063",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Slide 139, hệ thống kho của dịch vụ Xử lý đơn hàng bởi Shopee (FBS) được đặt tại hai trung tâm lớn nào?",
      "options": [
        {
          "id": "opt1",
          "text": "TP.HCM và Bắc Ninh"
        },
        {
          "id": "opt2",
          "text": "Huế và Phú Quốc"
        },
        {
          "id": "opt3",
          "text": "Đà Nẵng và Cần Thơ"
        },
        {
          "id": "opt4",
          "text": "Hải Phòng và Nha Trang"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 139 cho biết dịch vụ FBS có 2 kho lớn hiện đại tại TP.HCM và Bắc Ninh, có kho bảo mật cho hàng giá trị cao và khu vực chuyên biệt theo loại hàng.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_064",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Điều kiện về kích thước, trọng lượng và chứng từ để sản phẩm/shop có thể đăng ký sử dụng dịch vụ FBS (Slide 140) là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ nhận hàng thực phẩm tươi sống và xe máy"
        },
        {
          "id": "opt2",
          "text": "Không cần bất kỳ giấy tờ nào; sản phẩm nặng tối đa 1 tấn"
        },
        {
          "id": "opt3",
          "text": "Chỉ cần có Căn cước công dân; sản phẩm kích thước tối đa 50 cm và nặng tối đa 5 kg"
        },
        {
          "id": "opt4",
          "text": "Có giấy phép kinh doanh, chứng từ xuất xứ, xuất được hóa đơn VAT; sản phẩm kích thước không quá 150 cm và trọng lượng không quá 100 kg"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 140 quy định shop dùng FBS cần giấy phép KD, chứng từ xuất xứ, hóa đơn VAT; kích thước ≤ 150 cm và trọng lượng ≤ 100 kg.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_065",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Nhóm sản phẩm nào sau đây thuộc danh sách sản phẩm HẠN CHẾ (không được gửi vào kho FBS, Slide 140)?",
      "options": [
        {
          "id": "opt1",
          "text": "Sách giáo khoa, đồ dùng văn phòng phẩm và mỹ phẩm đóng hộp khô"
        },
        {
          "id": "opt2",
          "text": "Thiết bị gia dụng nhỏ và phụ kiện điện tử đóng gói tiêu chuẩn"
        },
        {
          "id": "opt3",
          "text": "Thực phẩm cần bảo quản đặc biệt (sữa, trứng, đông lạnh), Voucher & Dịch vụ, Ô tô/xe máy, và các mặt hàng thời trang/giày dép/túi ví"
        },
        {
          "id": "opt4",
          "text": "Tất cả mọi ngành hàng trên Shopee đều được gửi vào kho FBS"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 140 liệt kê 4 nhóm hạn chế của FBS: thực phẩm/đồ uống cần bảo quản đặc biệt, Voucher & Dịch vụ, Ô tô/mô tô/xe máy, và nhóm thời trang/túi ví/giày dép/phụ kiện thời trang/thể thao & du lịch.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_066",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Tính năng 'Trợ lý Chat' trên Shopee (Slide 142) gồm hai chức năng chính nào và giới hạn tối đa bao nhiêu ký tự cho Tin nhắn tự động?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ có Tin nhắn quảng bá; giới hạn 2.000 ký tự"
        },
        {
          "id": "opt2",
          "text": "Gọi video và gửi email; giới hạn 50 ký tự"
        },
        {
          "id": "opt3",
          "text": "Tin nhắn tự động và Tin nhắn nhanh; cả Tin nhắn tự động tiêu chuẩn và ngoài giờ làm việc chỉ bao gồm tối đa 600 ký tự"
        },
        {
          "id": "opt4",
          "text": "Tự động xóa đánh giá và tự động tạo đơn; không giới hạn ký tự"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 142 nêu rõ Trợ lý Chat có 2 chức năng chính (Tin nhắn tự động, Tin nhắn nhanh) và giới hạn tối đa 600 ký tự cho tin nhắn tự động.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_067",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Theo cơ chế hoạt động của Trợ lý Chat trên Shopee (Slide 142), nếu Shop bật đồng thời cả 'Tin nhắn tự động tiêu chuẩn' và 'Hỏi-Đáp (FAQ)' thì Người mua sẽ thấy nội dung nào trước tiên?",
      "options": [
        {
          "id": "opt1",
          "text": "Người mua nhận cùng lúc 10 tin nhắn tự động liên tiếp"
        },
        {
          "id": "opt2",
          "text": "Người mua không nhận được bất kỳ phản hồi nào"
        },
        {
          "id": "opt3",
          "text": "Người mua sẽ thấy các câu hỏi từ Hỏi-Đáp trước tiên; họ chỉ nhận Tin nhắn tự động tiêu chuẩn nếu chọn 'Chat với Người bán'"
        },
        {
          "id": "opt4",
          "text": "Hệ thống tự động tắt tính năng Hỏi-Đáp"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 142 quy định thứ tự ưu tiên: Hỏi-Đáp hiện trước, Tin nhắn tự động tiêu chuẩn chỉ gửi khi khách chọn Chat với Người bán (và không lặp lại trong vòng 24 giờ).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_068",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong Trợ lý Chat (Slide 142), điều gì xảy ra nếu Shop bật cả 'Tin nhắn tự động tiêu chuẩn' và 'Tin nhắn tự động ngoài giờ làm việc' rồi khách hàng nhắn tin lúc 23 giờ đêm (ngoài giờ làm việc)?",
      "options": [
        {
          "id": "opt1",
          "text": "Tài khoản khách hàng bị khóa đến sáng hôm sau"
        },
        {
          "id": "opt2",
          "text": "Người mua chỉ nhận được Tin nhắn tự động tiêu chuẩn"
        },
        {
          "id": "opt3",
          "text": "Người mua sẽ chỉ nhận được Tin nhắn tự động ngoài giờ làm việc"
        },
        {
          "id": "opt4",
          "text": "Người mua nhận cả 2 tin nhắn cùng lúc"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 142 nêu rõ khi bật cả 2 loại và khách nhắn ngoài giờ làm việc, hệ thống chỉ gửi Tin nhắn tự động ngoài giờ làm việc.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_069",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong nhóm giải pháp nâng cao hiệu quả hoạt động của Shop (Slide 151–153), nhóm hành động 'Dùng video trước/sau khi sử dụng sản phẩm, cam kết hoàn tiền nếu không đúng mô tả, miễn phí vận chuyển, lấy review khách cũ, quà tặng kèm' nhằm trực tiếp cải thiện chỉ số nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Tăng chi phí cố định của sàn"
        },
        {
          "id": "opt2",
          "text": "Tăng tỷ lệ hoàn hàng"
        },
        {
          "id": "opt3",
          "text": "Tăng Tỷ lệ chuyển đổi (CR)"
        },
        {
          "id": "opt4",
          "text": "Giảm lượt truy cập vào shop"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 151 liệt kê 14 giải pháp trực tiếp tăng Tỷ lệ chuyển đổi (CR), giúp biến người xem thành người mua.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_070",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong nhóm giải pháp 'Tăng số tiền mua trung bình cho một khách hàng (AOV)' trên Slide 152, nguyên lý Pareto nào được nhấn mạnh?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ bán duy nhất 1 sản phẩm giá thấp nhất trong shop"
        },
        {
          "id": "opt2",
          "text": "80% doanh thu đến từ các đơn hàng bị hủy"
        },
        {
          "id": "opt3",
          "text": "Giảm giá tất cả sản phẩm xuống 1.000đ để ai cũng chỉ mua 1 món"
        },
        {
          "id": "opt4",
          "text": "Tập trung tốt hơn vào nhóm khách hàng có khả năng chi trả nhiều (20% khách hàng sẽ mang lại 80% doanh số)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 152 gợi ý đóng gói combo, mua 4 tính 3, bán sản phẩm hỗ trợ/giá trị cao hơn, bố trí kiểu siêu thị và áp dụng quy tắc 20/80 tập trung vào nhóm khách chi trả cao.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_071",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong nhóm giải pháp 'Tăng lần quay lại mua hàng' (Slide 153), lưu ý pháp lý quan trọng nào về dữ liệu khách hàng được cập nhật theo Luật Bảo vệ dữ liệu cá nhân (BVDLCN) 2025?",
      "options": [
        {
          "id": "opt1",
          "text": "Chăm sóc khách cũ bằng công cụ trong sàn (ưu đãi follower, tin nhắn quảng bá); nếu thu thập dữ liệu ngoài sàn phải có sự đồng ý của khách hàng"
        },
        {
          "id": "opt2",
          "text": "Cấm hoàn toàn việc gửi ưu đãi follower cho khách cũ"
        },
        {
          "id": "opt3",
          "text": "Shop phải công khai số điện thoại của tất cả người mua lên mô tả sản phẩm"
        },
        {
          "id": "opt4",
          "text": "Shop được tự ý bán danh sách số điện thoại và địa chỉ của khách hàng cho bên thứ ba"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 153 cập nhật theo Luật BVDLCN 2025: ưu tiên chăm sóc bằng công cụ trong sàn, và việc thu thập dữ liệu ngoài sàn bắt buộc phải có sự đồng ý của khách.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_072",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Theo Slide 154 (Q&Me Vietnam E-commerce Market Report 2026), sự khác biệt cốt lõi nhất về hành vi mua sắm của khách hàng giữa Shopee và TikTok Shop là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Shopee: Khách chủ động TÌM sản phẩm → so sánh → MUA; TikTok Shop: Khách LƯỚT video/live → THẤY sản phẩm → MUA (khám phá qua nội dung)"
        },
        {
          "id": "opt2",
          "text": "TikTok Shop không có tính năng giỏ hàng"
        },
        {
          "id": "opt3",
          "text": "Shopee không có tính năng so sánh giá và đánh giá"
        },
        {
          "id": "opt4",
          "text": "Shopee chỉ bán qua livestream; TikTok Shop chỉ bán qua thanh tìm kiếm từ khóa"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Shopee thiên về Search Commerce (tìm kiếm – so sánh – mua), còn TikTok Shop thiên về Discovery/Shoppertainment Commerce (lướt video/live – thấy – mua).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_073",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo báo cáo Q&Me 2026 (giai đoạn 5/2025–4/2026) trên Slide 154, thị phần GMV và tốc độ tăng trưởng GMV của TikTok Shop tại Việt Nam đạt bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "44% thị phần GMV và tăng trưởng +83%"
        },
        {
          "id": "opt2",
          "text": "15% thị phần GMV và tăng trưởng +12%"
        },
        {
          "id": "opt3",
          "text": "5% thị phần GMV và tăng trưởng +3%"
        },
        {
          "id": "opt4",
          "text": "90% thị phần GMV và giảm -10%"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 154 nhấn mạnh lý do phải biết TikTok Shop: chiếm 44% thị phần GMV và tăng trưởng tới +83% trong giai đoạn 5/2025–4/2026.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_074",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo bảng so sánh Shopee và TikTok Shop năm 2026 (Slide 155), mức Phí giao dịch và Phí xử lý theo đơn của cả hai sàn vào tháng 5/2026 là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "Shopee 10%, TikTok Shop 0%"
        },
        {
          "id": "opt2",
          "text": "Phí giao dịch 15% và Phí theo đơn 20.000đ/đơn"
        },
        {
          "id": "opt3",
          "text": "Phí giao dịch 1% và Phí theo đơn 0đ"
        },
        {
          "id": "opt4",
          "text": "Phí giao dịch 6% và Phí theo đơn 3.000đ/đơn giao thành công"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 155 so sánh rõ: cả Shopee (từ 01/05/2026) và TikTok Shop (từ 09/05/2026) đều áp dụng phí giao dịch 6% và phí theo đơn 3.000đ/đơn, cộng thêm phí cố định/hoa hồng theo ngành hàng.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_075",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Slide 156, bốn kênh bán hàng chính trên nền tảng TikTok Shop bao gồm những kênh nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Email Marketing, SEO Google, Tờ rơi, và Telemarketing"
        },
        {
          "id": "opt2",
          "text": "Chỉ có duy nhất 1 kênh là Trang trưng bày"
        },
        {
          "id": "opt3",
          "text": "Đấu giá ngược, Báo in, SMS và Radio"
        },
        {
          "id": "opt4",
          "text": "Video gắn giỏ hàng, LIVE, Trang trưng bày / tab Cửa hàng, và Tiếp thị liên kết (KOC)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "4 kênh bán trên TikTok Shop gồm: (1) Video gắn giỏ hàng, (2) LIVE, (3) Trang trưng bày / tab Cửa hàng, (4) Tiếp thị liên kết (KOC).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_076",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong Tiếp thị liên kết trên TikTok Shop (Slide 157), sự khác biệt giữa 'Hợp tác mở' và 'Hợp tác mục tiêu' là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Hợp tác mở không trả hoa hồng; Hợp tác mục tiêu chỉ trả bằng tiền mặt ngoài sàn"
        },
        {
          "id": "opt2",
          "text": "Không có sự khác biệt nào giữa hai hình thức này"
        },
        {
          "id": "opt3",
          "text": "Hợp tác mở cho phép mọi creator đều có thể quảng bá sản phẩm với mức hoa hồng chung; Hợp tác mục tiêu là shop chủ động mời creator cụ thể và đặt mức hoa hồng riêng"
        },
        {
          "id": "opt4",
          "text": "Hợp tác mở chỉ dành cho Shopee Mall; Hợp tác mục tiêu dành cho shop thường"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 157 phân biệt rõ: Hợp tác mở (mọi creator đều lấy link bán, hoa hồng chung) và Hợp tác mục tiêu (shop mời creator cụ thể, hoa hồng riêng), kết hợp gửi mẫu thử & theo dõi đơn theo từng creator.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_077",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo biểu phí bán hàng TikTok Shop 2026 (Slide 158), với ngành hàng chưa có trong bảng biểu phí riêng, mức 'Hoa hồng nền tảng' áp dụng cho shop thường và shop Mall lần lượt là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "15% đối với shop thường và 20% đối với shop Mall"
        },
        {
          "id": "opt2",
          "text": "10% cho cả shop thường và shop Mall"
        },
        {
          "id": "opt3",
          "text": "0% đối với shop thường và 1% đối với shop Mall"
        },
        {
          "id": "opt4",
          "text": "4% đối với shop thường và 6,05% đối với shop Mall"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 158 ghi rõ biểu phí TikTok Shop 2026: Hoa hồng nền tảng mặc định 4% (shop thường), 6,05% (Mall); Phí giao dịch 6%; Phí xử lý đơn 3.000đ/đơn; Hoa hồng affiliate do shop tự đặt; Thuế khấu trừ 1,5%.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_078",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "HARD",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Một shop thường bán sản phẩm giá 200.000đ trên TikTok Shop (hoa hồng nền tảng 4%, phí giao dịch 6%, phí xử lý đơn 3.000đ, thuế khấu trừ 1,5%, hoa hồng KOC affiliate 10%). Tổng các khoản phí sàn, thuế và hoa hồng KOC cho đơn hàng thành công này là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "26.000đ"
        },
        {
          "id": "opt2",
          "text": "46.000đ"
        },
        {
          "id": "opt3",
          "text": "20.000đ"
        },
        {
          "id": "opt4",
          "text": "63.000đ"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Tổng tỷ lệ % = 4% + 6% + 1,5% + 10% = 21,5% × 200.000 = 43.000đ. Cộng phí xử lý đơn 3.000đ ⇒ Tổng cộng = 46.000đ.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_079",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong Slide 14 về Thiết lập vận chuyển Shop trên Shopee, nhóm hãng vận chuyển nào thuộc kênh 'Nhanh'?",
      "options": [
        {
          "id": "opt1",
          "text": "Các hãng hàng không quốc tế"
        },
        {
          "id": "opt2",
          "text": "Chỉ duy nhất GrabExpress và Ahamove"
        },
        {
          "id": "opt3",
          "text": "Shopee Xpress (SPX), Viettel Post, Giao Hàng Nhanh, Giao Hàng Tiết Kiệm, J&T Express, Best Express, VNPost Nhanh"
        },
        {
          "id": "opt4",
          "text": "Chỉ duy nhất VNPost Tiết Kiệm"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 14 phân 3 cột: Hỏa tốc (SPX Instant, GrabExpress, beDelivery, Ahamove); Nhanh (SPX, Viettel Post, GHN, GHTK, J&T, Ninja Van, Best Express, VNPost Nhanh); Tiết kiệm (VNPost Tiết Kiệm, GHN, Ninja Van).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_080",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Khi sử dụng công cụ 'Thêm Logo' vào hình ảnh sản phẩm trên Shopee (Slide 54), hình ảnh sau khi chỉnh sửa sẽ được lưu vào đâu nếu bạn lấy ảnh trực tiếp từ danh sách sản phẩm đang đăng bán?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ lưu trên máy tính cá nhân và không cập nhật lên Shopee"
        },
        {
          "id": "opt2",
          "text": "Bị xóa vĩnh viễn khỏi gian hàng"
        },
        {
          "id": "opt3",
          "text": "Tự động cập nhật trực tiếp vào mục 'Tất cả Sản phẩm'"
        },
        {
          "id": "opt4",
          "text": "Tự động gửi qua email cho khách hàng"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 54 lưu ý: ảnh chỉnh sửa từ danh sách SP đăng bán sẽ tự động cập nhật vào Tất cả Sản phẩm; ảnh từ Kho Hình ảnh/Video lưu vào mục Thêm Logo trong Kho; ảnh từ thiết bị lưu vào Kho Hình ảnh/Video.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_081",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong công cụ Trang Trí Shop (Slide 51), tính năng 'Sao chép Trang Trí từ phiên bản di động' giúp ích gì cho Người bán?",
      "options": [
        {
          "id": "opt1",
          "text": "Sao chép nhanh bảng phác thảo đã thiết kế trên phiên bản di động sang phiên bản máy tính để tiết kiệm thời gian và đồng bộ giao diện"
        },
        {
          "id": "opt2",
          "text": "Sao chép giao diện của shop đối thủ về shop mình"
        },
        {
          "id": "opt3",
          "text": "Chuyển toàn bộ đơn hàng sang ứng dụng TikTok"
        },
        {
          "id": "opt4",
          "text": "Tự động xóa toàn bộ sản phẩm trên phiên bản di động"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Tính năng số 6 trong Slide 51 cho phép sao chép bảng phác thảo từ bản mobile sang bản máy tính nhanh chóng.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_082",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong Slide 21, tính năng 'Chế độ Tạm nghỉ' trên Kênh Người Bán Shopee nên được bật trong tình huống nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Khi shop muốn rút tiền về tài khoản ngân hàng"
        },
        {
          "id": "opt2",
          "text": "Khi shop muốn tăng gấp đôi lượng đơn hàng trong ngày siêu sale"
        },
        {
          "id": "opt3",
          "text": "Khi shop muốn đăng thêm sản phẩm mới"
        },
        {
          "id": "opt4",
          "text": "Khi chủ shop bận nghỉ lễ, đi công tác hoặc tạm thời không thể xác nhận/đóng gói giao hàng đúng hạn, nhằm tránh phát sinh đơn hủy (NFR) và giao trễ (LSR)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Bật Chế độ Tạm nghỉ giúp ngăn khách đặt đơn mới trong thời gian shop không thể xử lý hàng, bảo vệ chỉ số NFR và LSR.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_083",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Slide 20, hạn mức rút tiền tối đa mỗi ngày từ Số dư Tài khoản Shopee về tài khoản ngân hàng là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "50.000.000đ/ngày"
        },
        {
          "id": "opt2",
          "text": "10.000.000đ/ngày"
        },
        {
          "id": "opt3",
          "text": "300.000.000đ/ngày"
        },
        {
          "id": "opt4",
          "text": "5.000.000đ/ngày"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Cả Thanh toán định kỳ và Thanh toán không định kỳ đều có hạn mức tối đa 300.000.000đ/ngày.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_084",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Slide 20, thời gian dự kiến xử lý lệnh rút tiền từ Số dư TK Shopee về ngân hàng là bao lâu (không tính thứ 7, Chủ nhật, ngày lễ)?",
      "options": [
        {
          "id": "opt1",
          "text": "Sau 6 tháng mới được nhận tiền"
        },
        {
          "id": "opt2",
          "text": "Trong vòng 5 giây bất kể ngày lễ"
        },
        {
          "id": "opt3",
          "text": "Trong vòng 24 giờ kể từ ngày tạo lệnh (trường hợp đặc biệt cần xác minh thêm có thể kéo dài 3–4 ngày làm việc)"
        },
        {
          "id": "opt4",
          "text": "Tối thiểu 30 ngày làm việc"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 20 ghi rõ: dự kiến xử lý trong 24h (trừ T7, CN, ngày lễ); trường hợp cần xác minh thêm có thể kéo dài 3–4 ngày làm việc.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_085",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Slide 62, nếu đăng bán một bộ gồm nhiều sản phẩm gộp chung, tên sản phẩm trên Shopee bắt buộc phải ghi rõ cụm từ nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Freeship toàn quốc"
        },
        {
          "id": "opt2",
          "text": "Hàng thanh lý siêu rẻ"
        },
        {
          "id": "opt3",
          "text": "Sản phẩm bán chạy nhất"
        },
        {
          "id": "opt4",
          "text": "Combo / Bộ sản phẩm"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 62 quy định: Nếu là bộ sản phẩm thì tên sản phẩm phải ghi rõ Combo/Bộ sản phẩm (và trong mô tả phải liệt kê đầy đủ từng sản phẩm trong combo theo Slide 67).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_086",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Theo Slide 68, khi đăng bán sản phẩm có nhiều lựa chọn về số lượng như khẩu trang y tế đóng hộp, người bán cần thể hiện thông tin số lượng như thế nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Thể hiện số lượng cụ thể ngay tại thông tin sản phẩm (ví dụ: Khẩu trang y tế, khẩu trang kháng khuẩn – 50 cái/1 hộp)"
        },
        {
          "id": "opt2",
          "text": "Không ghi số lượng để tránh bị so sánh giá"
        },
        {
          "id": "opt3",
          "text": "Đăng ảnh 50 cái nhưng giao thực tế 10 cái rồi giải thích qua chat"
        },
        {
          "id": "opt4",
          "text": "Chỉ ghi chung chung '1 hộp rất nhiều cái' để khách tự đoán"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 68 lấy chính ví dụ 'Khẩu trang y tế, khẩu trang kháng khuẩn - 50 cái/ 1 hộp' để yêu cầu thể hiện số lượng cụ thể, tránh gây hiểu lầm và khiếu nại.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_087",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Theo Slide 67, nếu một shop đăng bán điện thoại đã qua sử dụng (hàng cũ/second-hand) trên Shopee, yêu cầu bắt buộc trong phần Mô tả sản phẩm là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Không cần đề cập đến tình trạng cũ hay mới"
        },
        {
          "id": "opt2",
          "text": "Ghi rõ tình trạng bên ngoài và hiệu suất sử dụng một cách trung thực, rõ ràng, không lập lờ gây hiểu lầm"
        },
        {
          "id": "opt3",
          "text": "Chỉ ghi số điện thoại cá nhân để khách gọi hỏi riêng"
        },
        {
          "id": "opt4",
          "text": "Ghi là hàng mới 100% nguyên seal để dễ bán hơn"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 67 yêu cầu sản phẩm đã qua sử dụng phải mô tả trung thực tình trạng bên ngoài và hiệu suất sử dụng.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_088",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Một shop đăng bán kem dưỡng da viết trong mô tả: 'Sản phẩm giúp nâng ngực, trị mụn dứt điểm và loại bỏ nếp nhăn vĩnh viễn'. Theo Slide 69, những từ nào trong câu trên bị Shopee đánh dấu KHÔNG HỢP LỆ?",
      "options": [
        {
          "id": "opt1",
          "text": "Tất cả đều hợp lệ 100%"
        },
        {
          "id": "opt2",
          "text": "'Nâng ngực' (nên đổi thành Săn chắc), 'Trị' (đổi thành Hỗ trợ điều trị), 'Loại bỏ' (đổi thành Giảm thiểu)"
        },
        {
          "id": "opt3",
          "text": "'Sản phẩm' và 'giúp'"
        },
        {
          "id": "opt4",
          "text": "Chỉ từ 'kem dưỡng da' là không hợp lệ"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Bảng Slide 69 quy định cụ thể: Nâng ngực → Săn chắc; Trị → Hỗ trợ điều trị; Loại bỏ → Giảm thiểu.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_089",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong Chương Trình Của Shop (Slide 88), dấu hiệu nhận diện trực quan xuất hiện trên ảnh sản phẩm khi shop tạo giảm giá bằng công cụ này là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Khung viền màu đen bao quanh toàn bộ gian hàng"
        },
        {
          "id": "opt2",
          "text": "Logo Shopee Mall màu đỏ ở giữa hình"
        },
        {
          "id": "opt3",
          "text": "Không có bất kỳ hiển thị khác biệt nào"
        },
        {
          "id": "opt4",
          "text": "Thẻ giảm giá màu vàng được gắn tại góc phải sản phẩm"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 88 mô tả Chương trình của Shop gắn thẻ giảm giá màu vàng tại góc phải sản phẩm để thu hút người mua.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_090",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong thiết lập 'Combo Khuyến Mãi' (Slide 89), điều kiện ràng buộc bắt buộc đối với loại 'Giảm theo số tiền' và 'Giảm giá đặc biệt' là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Số tiền giảm phải thấp hơn tổng giá trị tất cả mặt hàng trong combo; và giá Combo đặc biệt phải thấp hơn tổng giá ban đầu của các mặt hàng đó"
        },
        {
          "id": "opt2",
          "text": "Số tiền giảm phải lớn hơn giá trị đơn hàng để trả thêm tiền cho khách"
        },
        {
          "id": "opt3",
          "text": "Giá Combo đặc biệt phải cao hơn gấp đôi tổng giá ban đầu"
        },
        {
          "id": "opt4",
          "text": "Combo chỉ áp dụng khi khách mua đúng 1 sản phẩm"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 89 nêu rõ 2 lưu ý hợp lệ cho Combo theo số tiền và Combo giá đặc biệt để đảm bảo người mua thực sự nhận được mức giá ưu đãi.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_091",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Một buổi livestream bán hàng của Shop S kéo dài 2 giờ, đạt 10.000 lượt xem (4.000 người xem duy nhất), 1.200 lượt nhấp sản phẩm, 160 đơn hàng với tổng doanh thu 32.000.000đ. Tỷ lệ nhấp sản phẩm, Tỷ lệ chuyển đổi (theo người xem) và Doanh thu mỗi giờ live lần lượt là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "Tỷ lệ nhấp SP = 1,2%; Tỷ lệ chuyển đổi = 40%; Doanh thu/giờ live = 64.000.000đ"
        },
        {
          "id": "opt2",
          "text": "Tỷ lệ nhấp SP = 12%; Tỷ lệ chuyển đổi = 4%; Doanh thu/giờ live = 16.000.000đ"
        },
        {
          "id": "opt3",
          "text": "Tỷ lệ nhấp SP = 30%; Tỷ lệ chuyển đổi = 1,6%; Doanh thu/giờ live = 32.000.000đ"
        },
        {
          "id": "opt4",
          "text": "Tỷ lệ nhấp SP = 4%; Tỷ lệ chuyển đổi = 12%; Doanh thu/giờ live = 8.000.000đ"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Theo Slide 112: Tỷ lệ nhấp SP = 1.200/10.000 = 12%; Tỷ lệ chuyển đổi = 160/4.000 = 4%; Doanh thu mỗi giờ live = 32.000.000/2 = 16.000.000đ/giờ.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_092",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Theo Slide 110, nếu trước khi bấm phát livestream mà shop quên chưa thêm sản phẩm nào vào giỏ hàng livestream, hậu quả là gì và cách khắc phục ra sao?",
      "options": [
        {
          "id": "opt1",
          "text": "Livestream sẽ bị tắt nếu không có sản phẩm trong giỏ hàng; người bán có thể thêm sản phẩm trước khi live (Thêm sản phẩm liên quan) hoặc thêm ngay trong lúc đang live tại giỏ hàng Livestream"
        },
        {
          "id": "opt2",
          "text": "Không ảnh hưởng gì, shop có thể livestream 5 tiếng không có sản phẩm"
        },
        {
          "id": "opt3",
          "text": "Shopee sẽ tự động chọn ngẫu nhiên sản phẩm của shop khác bỏ vào giỏ"
        },
        {
          "id": "opt4",
          "text": "Shop bị xóa tài khoản vĩnh viễn ngay lập tức"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 110 hướng dẫn 2 cách thêm sản phẩm vào giỏ hàng live (trước khi bắt đầu hoặc ngay trong khi đang live) để tránh bị tắt livestream.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_093",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong Slide 134 về Đơn hủy, khi Người mua gửi yêu cầu hủy đơn SAU KHI đơn hàng đã được bàn giao cho đơn vị vận chuyển thì ai là người có toàn quyền quyết định chấp nhận hay từ chối yêu cầu đó?",
      "options": [
        {
          "id": "opt1",
          "text": "Người bán được hoàn toàn quyết định yêu cầu hủy đơn của Người mua"
        },
        {
          "id": "opt2",
          "text": "Đơn vị vận chuyển tự ý giữ lại hàng để bán"
        },
        {
          "id": "opt3",
          "text": "Người mua tự xóa đơn trên tài khoản của Người bán"
        },
        {
          "id": "opt4",
          "text": "Hệ thống tự động hủy ngay lập tức không cần hỏi Người bán"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 134 nêu rõ: Trước khi giao ĐVVC thì cả 2 bên có thể hủy; sau khi đã giao ĐVVC thì Người bán có toàn quyền quyết định chấp nhận hay từ chối yêu cầu hủy của Người mua.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_094",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Slide 119, Người bán có thể tặng 'Xu của Shop' cho Người mua thông qua những hoạt động chính nào trên Shopee?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ được tặng khi khách mua trực tiếp tại cửa hàng vật lý"
        },
        {
          "id": "opt2",
          "text": "Tặng khi khách hủy đơn hàng"
        },
        {
          "id": "opt3",
          "text": "Chuyển khoản trực tiếp bằng tiền mặt qua bưu điện"
        },
        {
          "id": "opt4",
          "text": "Trong buổi Livestream của Shop, chương trình Giải thưởng của Shop (Vòng quay may mắn) và Xu thưởng Đánh giá"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 117, 119 & 121 cho thấy Xu của Shop dùng để kích thích tương tác qua Livestream, Giải thưởng của Shop và Xu thưởng Đánh giá.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_095",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong danh sách giải pháp 'Tăng lần quay lại mua hàng' (Slide 153), triết lý dịch vụ khách hàng 'Hứa ít làm nhiều' mang ý nghĩa gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Hứa giao hàng trong 1 ngày nhưng giao sau 10 ngày"
        },
        {
          "id": "opt2",
          "text": "Không bao giờ trả lời tin nhắn của khách hàng"
        },
        {
          "id": "opt3",
          "text": "Chỉ bán sản phẩm có giá rẻ nhất mà bỏ qua chất lượng"
        },
        {
          "id": "opt4",
          "text": "Không phóng đại quá mức cam kết, nhưng khi giao hàng và phục vụ lại vượt kỳ vọng của khách (giao sớm hơn dự kiến, đóng gói chỉn chu, quà nhỏ cảm ơn) để tạo ấn tượng tích cực"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "'Hứa ít làm nhiều' (Under-promise, over-deliver) giúp khách hàng hài lòng vượt mong đợi và chủ động quay lại mua hàng nhiều lần.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_096",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Một thương hiệu bán sản phẩm tiêu dùng có tính trình diễn cao, dễ quay video ngắn giải trí bắt trend (ví dụ: đồ gia dụng thông minh, mỹ phẩm trang điểm). Theo bảng so sánh Slide 154–155, nền tảng nào có lợi thế bùng nổ traffic khám phá nhanh hơn?",
      "options": [
        {
          "id": "opt1",
          "text": "TikTok Shop (mạnh về khám phá qua video ngắn, LIVE và hệ sinh thái KOC/Creator)"
        },
        {
          "id": "opt2",
          "text": "Không thể bán trên bất kỳ sàn TMĐT nào"
        },
        {
          "id": "opt3",
          "text": "Chỉ nên gửi thư tay qua bưu điện"
        },
        {
          "id": "opt4",
          "text": "Chỉ nên đăng trên mục rao vặt báo giấy"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "TikTok Shop mạnh về hành vi khám phá qua nội dung (video ngắn, LIVE, KOC), đặc biệt hiệu quả với các sản phẩm trực quan, dễ demo công dụng.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_097",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Ngược lại, với mặt hàng khách thường chủ động gõ tên mã sản phẩm cụ thể để tìm kiếm, so sánh giá và thông số (ví dụ: linh kiện điện tử, phụ tùng thay thế, sách giáo trình), sàn nào có lợi thế về nhu cầu tìm kiếm (Search) hơn theo Slide 154–155?",
      "options": [
        {
          "id": "opt1",
          "text": "Cả Shopee và TikTok Shop đều không có thanh tìm kiếm"
        },
        {
          "id": "opt2",
          "text": "Chỉ nên bán qua tin nhắn SMS"
        },
        {
          "id": "opt3",
          "text": "Shopee (mạnh về hành vi Tìm kiếm → So sánh → Mua, nguồn traffic chính từ tìm kiếm, khuyến mãi và quảng cáo trong sàn)"
        },
        {
          "id": "opt4",
          "text": "TikTok Shop hoàn toàn không có khách mua hàng"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Shopee có ưu thế nổi bật với các sản phẩm có nhu cầu tìm kiếm rõ ràng (Search-driven), nơi khách gõ từ khóa, so sánh giá/review và áp voucher.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_098",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong Slide 113 về Quản lý KOC, vì sao việc 'Theo dõi tỷ lệ hoàn đơn theo từng KOC' lại cần thiết bên cạnh việc theo dõi doanh số?",
      "options": [
        {
          "id": "opt1",
          "text": "Vì Shopee yêu cầu mỗi KOC phải có tối thiểu 50% đơn hoàn"
        },
        {
          "id": "opt2",
          "text": "Để trả thêm gấp đôi hoa hồng cho KOC có tỷ lệ hoàn đơn cao nhất"
        },
        {
          "id": "opt3",
          "text": "Tỷ lệ hoàn đơn không ảnh hưởng đến lợi nhuận của shop"
        },
        {
          "id": "opt4",
          "text": "Để phát hiện trường hợp KOC tư vấn thái quá hoặc thổi phồng công dụng khiến khách chốt đơn bốc đồng rồi hủy/hoàn hàng cao, gây thiệt hại chi phí vận hành cho shop"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "KOC tạo nhiều đơn nhưng tỷ lệ hoàn cao (do nói quá công dụng hoặc lệch tệp khách) sẽ làm tăng chi phí đóng gói, vận chuyển ngược và giảm lợi nhuận thực.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_099",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong Slide 137 về 'Giao không thành công', nếu kiện hàng bị thất lạc trong quá trình vận chuyển trả lại cho Shop và đủ điều kiện bồi thường, tiền bồi thường sẽ được Shopee xử lý như thế nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Shopee tặng lại 100 Shopee Xu thay cho tiền hàng"
        },
        {
          "id": "opt2",
          "text": "Shipper mang tiền mặt đến nhà Người bán vào cuối năm"
        },
        {
          "id": "opt3",
          "text": "Số tiền bồi thường sẽ được thêm trực tiếp vào Số dư Tài khoản Shopee của Người bán"
        },
        {
          "id": "opt4",
          "text": "Người bán không bao giờ được bồi thường khi hàng thất lạc"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 137 nêu rõ: Với kiện hàng thất lạc đủ điều kiện bồi thường, số tiền bồi thường sẽ được cộng vào Số dư TK Shopee của Người bán.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_100",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong phần Chuẩn bị trước một phiên livestream (Slide 111), vì sao bước 'Kiểm tra tồn kho' lại là yếu tố sống còn về mặt vận hành?",
      "options": [
        {
          "id": "opt1",
          "text": "Để có thể tăng giá gấp 3 lần ngay trong buổi live"
        },
        {
          "id": "opt2",
          "text": "Đảm bảo có đủ hàng thật để xác nhận và đóng gói giao đúng hạn ngay sau phiên live, tránh bán vượt tồn kho dẫn tới hủy đơn hàng loạt và dính Sao Quả Tạ"
        },
        {
          "id": "opt3",
          "text": "Không cần kiểm tra tồn kho vì có thể hủy đơn thoải mái sau live"
        },
        {
          "id": "opt4",
          "text": "Để biết nên tắt livestream sau 5 phút"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Livestream dễ tạo cú sốc nhu cầu ngắn hạn; nếu không chốt tồn kho chính xác trước live, shop sẽ đối mặt với quá tải, hết hàng, hủy đơn và bị phạt NFR/LSR.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_101",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Slide 6, khi một nhà bán lẻ phân phối NHIỀU thương hiệu ủy quyền trên Shopee (ví dụ Người bán XYZ), quy tắc đặt tên Cửa hàng ủy quyền chuẩn là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "XYZ Authorised Store bởi Shopee"
        },
        {
          "id": "opt2",
          "text": "Tên tất cả 20 thương hiệu + Official Store"
        },
        {
          "id": "opt3",
          "text": "Tên Người bán + Authorised Store (ví dụ: XYZ Authorised Store)"
        },
        {
          "id": "opt4",
          "text": "Shopee Mall XYZ Store"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 6 quy định: Cửa hàng ủy quyền nhiều thương hiệu đặt theo mẫu 'Tên Người bán + Authorised Store' (VD: XYZ Authorised Store).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_102",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Theo Slide 6, ba lợi ích trực tiếp của việc đặt một 'Tên Shop' chuyên nghiệp, dễ nhớ và phản ánh sản phẩm đang bán là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Tạo ấn tượng tích cực đầu tiên và tăng độ tin cậy; tăng tỷ lệ gợi nhớ cho lần mua tiếp theo; giúp người mua dễ dàng tìm thấy shop hơn"
        },
        {
          "id": "opt2",
          "text": "Tự động lên top 1 tìm kiếm mà không cần tối ưu sản phẩm"
        },
        {
          "id": "opt3",
          "text": "Không cần xác minh Căn cước công dân"
        },
        {
          "id": "opt4",
          "text": "Được miễn 100% phí xử lý giao dịch và phí hạ tầng"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 6 nêu 3 giá trị của tên shop chuẩn: tạo ấn tượng & độ tin cậy cao, tăng khả năng gợi nhớ mua lại, và giúp khách dễ tìm đúng ngành hàng.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_103",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Slide 16 (dữ liệu Metric Q3/2026), tỷ trọng doanh số đến từ các sản phẩm có giá DƯỚI 200 nghìn đồng trên 4 sàn TMĐT đã thay đổi như thế nào so với cùng kỳ năm 2025?",
      "options": [
        {
          "id": "opt1",
          "text": "Tăng từ 42,2% lên 90%"
        },
        {
          "id": "opt2",
          "text": "Không thay đổi, giữ nguyên 50,1%"
        },
        {
          "id": "opt3",
          "text": "Giảm về 0% do khách không còn mua hàng dưới 200 nghìn"
        },
        {
          "id": "opt4",
          "text": "Giảm từ 50,1% (Q3/2025) xuống còn 42,2% (Q3/2026), trong khi nhóm trên 1 triệu đồng tăng từ 14,5% lên 19%"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 16 cho thấy xu hướng nâng cấp giỏ hàng rõ rệt: phân khúc <200k giảm từ 50,1% xuống 42,2%, còn phân khúc >1 triệu tăng từ 14,5% lên 19%.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_104",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Tại sao đối với các đơn hàng giá trị cao (>1 triệu đồng) trên Slide 16, rủi ro COD lại nặng nề hơn nhiều so với đơn giá trị nhỏ?",
      "options": [
        {
          "id": "opt1",
          "text": "Vì Shopee cấm thanh toán COD cho mọi sản phẩm trên 500.000đ"
        },
        {
          "id": "opt2",
          "text": "Vì shipper không được phép thu tiền mặt trên 1 triệu đồng"
        },
        {
          "id": "opt3",
          "text": "Vì khi khách không nhận hàng, shop mất phí vận chuyển 2 chiều, đọng vốn giá trị lớn và tăng rủi ro hư hỏng/thất lạc trong quá trình hoàn về"
        },
        {
          "id": "opt4",
          "text": "Vì đơn COD giá trị cao bị đánh thuế 50%"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 16 chỉ ra rủi ro COD ở đơn giá trị cao: khách không nhận khiến shop mất phí vận chuyển 2 chiều, nên cần khuyến khích thanh toán trước và khai giá trị/mua bảo hiểm hàng hóa.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_105",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo báo cáo Q&Me 2026 trên Slide 17 về 'Hàng thiết yếu & chuỗi lạnh', nhóm thực phẩm – tạp hóa tăng trưởng bao nhiêu % và đạt doanh số bao nhiêu tỷ USD?",
      "options": [
        {
          "id": "opt1",
          "text": "Giảm -15%, đạt doanh số 100 triệu USD"
        },
        {
          "id": "opt2",
          "text": "Tăng +5%, đạt doanh số 50 triệu USD"
        },
        {
          "id": "opt3",
          "text": "Tăng +10%, sữa & trứng giảm một nửa"
        },
        {
          "id": "opt4",
          "text": "Tăng +45%, đạt doanh số 1,24 tỷ USD (trong đó sữa & trứng có sản lượng tăng gần gấp đôi ×2)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 17 ghi nhận tăng trưởng bùng nổ của nhóm hàng thiết yếu: thực phẩm/tạp hóa +45% (1,24 tỷ USD) và sữa & trứng tăng gần gấp đôi sản lượng.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_106",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Một cửa hàng bán sữa chua và thực phẩm tươi sống trên sàn TMĐT muốn giảm tối đa tỷ lệ hàng hỏng khi giao. Theo Slide 17, bộ 4 giải pháp vận hành chuỗi lạnh chuẩn cần áp dụng là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Gửi hàng vào kho FBS mặc dù FBS hạn chế thực phẩm cần bảo quản đặc biệt"
        },
        {
          "id": "opt2",
          "text": "Để khách đặt trước 15 ngày rồi giao bằng xe tải thường"
        },
        {
          "id": "opt3",
          "text": "Bật kênh vận chuyển Tiết kiệm toàn quốc, dùng túi nilon thường và xuất hàng theo thứ tự nhập sau xuất trước"
        },
        {
          "id": "opt4",
          "text": "Bật giao nhanh/hỏa tốc nội thành, dùng bao bì giữ nhiệt (thùng xốp + đá gel), quản lý hạn sử dụng theo FEFO, và giới hạn khu vực giao"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 17 liệt kê đủ 4 trụ cột logistics chuỗi lạnh: Giao nhanh (hỏa tốc/trong ngày), Bao bì giữ nhiệt (thùng xốp, đá gel), FEFO (hết hạn trước – xuất trước), và Giới hạn khu vực giao.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_107",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Theo Slide 46 về 'Hình ảnh/video & mô tả shop', bốn nguyên tắc tạo môi trường kinh doanh lành mạnh trên Shopee bao gồm điều nào sau đây?",
      "options": [
        {
          "id": "opt1",
          "text": "Không cần kiểm duyệt nội dung video nếu chỉ dài dưới 15 giây"
        },
        {
          "id": "opt2",
          "text": "Được phép lấy ảnh của đối thủ miễn là xóa logo của họ"
        },
        {
          "id": "opt3",
          "text": "Hình ảnh/video phải giống hàng thật nhất có thể; tự làm hoặc được phép sử dụng (không ăn cắp của đối thủ); không dung tục/bạo lực/phân biệt đối xử; phù hợp lứa tuổi với hàng trẻ em"
        },
        {
          "id": "opt4",
          "text": "Chỉnh sửa ảnh khác hoàn toàn sản phẩm thật để tăng tỷ lệ click"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 46 nhấn mạnh tính trung thực của hình ảnh/video, tôn trọng bản quyền (không sao chép của đối thủ) và an toàn nội dung.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_108",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong phần 'Mô tả shop' trên Shopee (Slide 47), ba nhóm thông tin chính nên được đề cập để tạo sự chuyên nghiệp và tin cậy là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Giới thiệu quá trình hình thành & mặt hàng thế mạnh; các chế độ ưu đãi/khuyến mãi/bảo hành/thông tin sỉ; và các lưu ý cho khách khi đặt mua"
        },
        {
          "id": "opt2",
          "text": "Thông tin nói xấu các gian hàng đối thủ"
        },
        {
          "id": "opt3",
          "text": "Danh sách mật khẩu tài khoản phụ của shop"
        },
        {
          "id": "opt4",
          "text": "Đường dẫn dẫn khách sang thanh toán trực tiếp trên website ngoài"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 47 gợi ý 3 nhóm thông tin chuẩn nên có trong Mô tả shop để tăng uy tín mà vẫn tuân thủ chính sách sàn.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_109",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong giao diện công cụ 'Trang Trí Shop' (Slide 51), mục 'Thanh điều hướng' (số 4) và 'Bảng chi tiết' (số 5) lần lượt có chức năng gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Thanh điều hướng dùng để in phiếu giao hàng; Bảng chi tiết dùng để rút tiền"
        },
        {
          "id": "opt2",
          "text": "Thanh điều hướng dùng để trả lời chat khách hàng"
        },
        {
          "id": "opt3",
          "text": "Cả hai đều dùng để xóa tài khoản phụ"
        },
        {
          "id": "opt4",
          "text": "Thanh điều hướng dùng để chỉnh sửa và sắp xếp thứ tự hiển thị hình ảnh/mục thiết kế; Bảng chi tiết dùng để tùy chỉnh từng mục thiết kế (thêm ảnh, gắn sản phẩm...)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 51 mô tả 9 thành phần Trang Trí Shop, trong đó Thanh điều hướng sắp xếp thứ tự hiển thị và Bảng chi tiết tùy chỉnh nội dung cho từng module.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_110",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Theo Slide 61, việc đăng tải hình ảnh và mô tả sản phẩm chính xác, đầy đủ trên Shopee mang lại tác động kép nào cho gian hàng?",
      "options": [
        {
          "id": "opt1",
          "text": "Vừa thu hút nhiều Người mua hơn (tăng CR), vừa giảm tỷ lệ khiếu nại Trả hàng/Hoàn tiền (giảm NFR)"
        },
        {
          "id": "opt2",
          "text": "Giúp miễn phí giao hàng hỏa tốc toàn quốc"
        },
        {
          "id": "opt3",
          "text": "Chỉ giúp đẹp mắt nhưng không ảnh hưởng đến tỷ lệ hoàn hàng"
        },
        {
          "id": "opt4",
          "text": "Giúp giảm kích thước thực tế của kiện hàng"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 61 nêu rõ: Hình ảnh và mô tả trung thực, đầy đủ giúp khách hiểu đúng sản phẩm trước khi mua, từ đó tăng chuyển đổi và giảm mạnh khiếu nại trả hàng/hoàn tiền.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_111",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Theo Slide 66, công thức đặt tên sản phẩm chuẩn cho ngành hàng 'Máy tính và laptop' trên Shopee là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Thương hiệu + Giá tiền + Dung lượng pin mAh"
        },
        {
          "id": "opt2",
          "text": "Loại + Thương hiệu + Kích thước màn hình + Model + Loại CPU Brand"
        },
        {
          "id": "opt3",
          "text": "Loại + Thương hiệu + Giới tính + Màu sắc"
        },
        {
          "id": "opt4",
          "text": "Loại + Trọng lượng gram + Mùi hương"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Ví dụ chuẩn Slide 66: 'Máy tính ASUS VivoBook Pro 15 N580GD-E6152T/Intel® Core™ i7-8750'.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_112",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Theo bảng Slide 66, công thức đặt tên chuẩn cho ngành hàng 'Điện thoại di động' là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Loại + Công suất bóng đèn + Màu ánh sáng"
        },
        {
          "id": "opt2",
          "text": "Loại + Chất liệu vải + Size quần áo"
        },
        {
          "id": "opt3",
          "text": "Loại + Số lượng bịch + Độ tuổi bé"
        },
        {
          "id": "opt4",
          "text": "Loại + Thương hiệu + Model + Dung lượng bộ nhớ + (Màu sắc)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Ví dụ chuẩn Slide 66: 'Điện thoại Xiaomi Redmi 6 3GB+32GB'.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_113",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Theo bảng Slide 66, công thức đặt tên chuẩn cho ngành hàng 'Sức khỏe & Sắc đẹp' là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Loại + Thương hiệu + Model + Trọng lượng/Số lượng/Dung tích"
        },
        {
          "id": "opt2",
          "text": "Loại + Giới tính + Size giày"
        },
        {
          "id": "opt3",
          "text": "Loại + Chất liệu nhựa + Sản phẩm tương thích"
        },
        {
          "id": "opt4",
          "text": "Loại + Thương hiệu + Kích thước màn hình + CPU"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Ví dụ chuẩn Slide 66: 'Sữa Rửa Mặt Neutrogena Visibly Clear 200ml'.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_114",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Theo bảng Slide 66, công thức đặt tên chuẩn cho ngành hàng 'Mẹ & Bé' (ví dụ: Tã dán Merries M58 1 bịch) là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Loại + Thương hiệu + Model + Loại + (Số lượng)"
        },
        {
          "id": "opt2",
          "text": "Thương hiệu + Tỷ lệ giảm giá"
        },
        {
          "id": "opt3",
          "text": "Loại + Thương hiệu + Dung lượng mAh"
        },
        {
          "id": "opt4",
          "text": "Loại + Công suất Watt + Chuẩn đui đèn"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 66 quy định cho Mẹ & Bé: Loại + Thương hiệu + Model + Loại + (Số lượng), VD: Tã dán Merries M58 1 bịch.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_115",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Theo Slide 63, với sản phẩm KHÔNG có thương hiệu (ví dụ: Xốp dán tường giả gạch kích thước 70 × 77 cm), công thức đặt tên sản phẩm chuẩn trên Shopee là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Tên người bán + Từ khóa 'Bán chạy nhất'"
        },
        {
          "id": "opt2",
          "text": "Tự bịa tên thương hiệu nổi tiếng + Loại sản phẩm"
        },
        {
          "id": "opt3",
          "text": "Loại sản phẩm + Mô tả sản phẩm"
        },
        {
          "id": "opt4",
          "text": "Chỉ ghi kích thước '70 x 77 cm'"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 63 nêu rõ công thức cho sản phẩm không có thương hiệu: Tên sản phẩm = Loại sản phẩm + Mô tả sản phẩm.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_116",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Theo bảng Slide 69 về từ khóa mô tả sản phẩm, nếu muốn mô tả một sản phẩm khử mùi cơ thể hoặc dầu gội trị gàu cho hợp lệ trên Shopee, shop nên đổi 'Không tiết mồ hôi' và 'Loại bỏ gàu vĩnh viễn' thành cụm từ nào?",
      "options": [
        {
          "id": "opt1",
          "text": "'Chữa dứt điểm mồ hôi' và 'Diệt gàu 100%'"
        },
        {
          "id": "opt2",
          "text": "'Hạn chế tiết mồ hôi' và 'Ngăn ngừa gàu'"
        },
        {
          "id": "opt3",
          "text": "'Gây tê tuyến mồ hôi' và 'Tetracycline trị gàu'"
        },
        {
          "id": "opt4",
          "text": "Giữ nguyên vì không cần thay đổi"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 69 chỉ rõ: Không tiết mồ hôi → Hạn chế tiết mồ hôi; Loại bỏ gàu vĩnh viễn → Ngăn ngừa gàu.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_117",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Tương tự theo bảng Slide 69, các cụm từ 'Diệt nấm', 'Giảm béo', 'Trị cellulite' cần được điều chỉnh thành cụm từ hợp lệ nào trên Shopee?",
      "options": [
        {
          "id": "opt1",
          "text": "'Loại bỏ nấm vĩnh viễn', 'Giảm cân cấp tốc'"
        },
        {
          "id": "opt2",
          "text": "'Ngăn ngừa nấm', 'Hỗ trợ giảm béo', 'Hỗ trợ giảm cellulite'"
        },
        {
          "id": "opt3",
          "text": "Tất cả các cụm từ trên đều không cần sửa"
        },
        {
          "id": "opt4",
          "text": "'Chữa nấm tận gốc', 'Triệt tiêu mỡ', 'Gây tê cellulite'"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 69 chuyển các cam kết khẳng định y khoa tuyệt đối sang cụm từ mang tính hỗ trợ/ngăn ngừa hợp lệ: Diệt nấm → Ngăn ngừa nấm, Giảm béo → Hỗ trợ giảm béo, Trị cellulite → Hỗ trợ giảm cellulite.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_118",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong Slide 85 về Chương trình khuyến mãi cùng Shopee, khi nhận được thông báo đề cử sản phẩm không thành công, Người bán nên thao tác thế nào để biết lý do cụ thể?",
      "options": [
        {
          "id": "opt1",
          "text": "Chọn OK sau đó chọn 'Check Reason' (Kiểm tra lý do) để xem nguyên nhân cụ thể và điều chỉnh theo hướng dẫn"
        },
        {
          "id": "opt2",
          "text": "Xóa toàn bộ gian hàng để tạo lại từ đầu"
        },
        {
          "id": "opt3",
          "text": "Tăng giá sản phẩm lên gấp 5 lần rồi đăng ký lại"
        },
        {
          "id": "opt4",
          "text": "Nhắn tin spam liên tục vào tài khoản của khách hàng"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 85 hướng dẫn chọn OK → Check Reason để xem lý do từ chối cụ thể (quá hạn, ≥3 Sao Quả Tạ, thời gian chuẩn bị hàng, đánh giá, tỷ lệ hàng đặt trước...).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_119",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Theo Slide 88, sản phẩm nào mới xuất hiện trong danh sách 'Sản phẩm giảm giá' khi Người bán tạo 'Tin nhắn quảng bá' trên Kênh Người Bán?",
      "options": [
        {
          "id": "opt1",
          "text": "Các sản phẩm đã kết thúc khuyến mãi từ tháng trước"
        },
        {
          "id": "opt2",
          "text": "Chỉ các sản phẩm thuộc chương trình giảm giá Đang diễn ra"
        },
        {
          "id": "opt3",
          "text": "Các sản phẩm bị khóa do vi phạm giảm giá quá 50%"
        },
        {
          "id": "opt4",
          "text": "Tất cả các sản phẩm đã hết hàng và đã ẩn"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 88 lưu ý: Chỉ các sản phẩm thuộc chương trình giảm giá Đang diễn ra mới xuất hiện tại danh sách Sản phẩm giảm giá của trang Tin nhắn quảng bá.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_120",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Một shop bán 3 sản phẩm cùng giá 25.000đ/món (tổng giá gốc 75.000đ). Nếu shop muốn tạo 'Combo Khuyến Mãi – Giảm giá đặc biệt' (Slide 89), mức giá combo nào sau đây là HỢP LỆ?",
      "options": [
        {
          "id": "opt1",
          "text": "Mua 1 sản phẩm với giá 90.000đ"
        },
        {
          "id": "opt2",
          "text": "Mua 3 sản phẩm với tổng giá tiền 75.000đ"
        },
        {
          "id": "opt3",
          "text": "Mua 3 sản phẩm với tổng giá tiền 80.000đ"
        },
        {
          "id": "opt4",
          "text": "Mua 3 sản phẩm với tổng giá tiền 65.000đ (thấp hơn tổng giá gốc 75.000đ)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Theo Slide 89, giá Combo đặc biệt bắt buộc phải thấp hơn tổng giá ban đầu của tất cả các mặt hàng trong Combo đó.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_121",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Sự khác biệt chính giữa công cụ 'Flash Sale Của Shop' (Slide 92–93) và 'Chương Trình Của Shop' (Slide 88) là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Flash Sale Của Shop tạo ưu đãi trong các khung giờ ngắn có đồng hồ đếm ngược ngay tại trang chủ Shop nhằm kích thích tâm lý mua gấp (FOMO), còn Chương Trình Của Shop giảm giá dài hạn hơn"
        },
        {
          "id": "opt2",
          "text": "Flash Sale Của Shop tự động miễn toàn bộ phí cố định của sàn"
        },
        {
          "id": "opt3",
          "text": "Flash Sale Của Shop chỉ áp dụng cho hàng trên 10 triệu đồng"
        },
        {
          "id": "opt4",
          "text": "Chương Trình Của Shop không cho phép giảm giá sản phẩm"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Flash Sale Của Shop tận dụng tính khan hiếm theo khung giờ ngắn và số lượng giới hạn để đẩy nhanh tốc độ ra quyết định của khách.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_122",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Công cụ 'Quảng cáo Livestream' trên Shopee (Slide 103) giúp đẩy hiển thị buổi livestream của Shop tại những vị trí nổi bật nào trên sàn?",
      "options": [
        {
          "id": "opt1",
          "text": "Hiển thị trên màn hình khóa điện thoại của người chưa cài Shopee"
        },
        {
          "id": "opt2",
          "text": "Chỉ hiển thị trong mục Đơn đã hủy"
        },
        {
          "id": "opt3",
          "text": "Trang chủ Shopee Live, mục Khám phá và mục Dành cho bạn"
        },
        {
          "id": "opt4",
          "text": "Chỉ hiển thị trong hộp thư rác của người mua"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 103 nêu rõ 3 vị trí nổi bật của Quảng cáo Livestream: trang chủ Shopee Live, mục Khám phá và mục Dành cho bạn.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_123",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Một shop thiết lập lịch chạy Quảng cáo Livestream Shopee từ 19h đến 22h, nhưng thực tế shop chỉ phát livestream từ 20h đến 21h30 cùng ngày. Theo Slide 103, Shopee sẽ tính phí quảng cáo trong khoảng thời gian nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Tính phí từ 19h đến 24h"
        },
        {
          "id": "opt2",
          "text": "Tính phí trọn vẹn cả 3 tiếng từ 19h đến 22h"
        },
        {
          "id": "opt3",
          "text": "Không tính phí vì shop live trễ hơn lịch"
        },
        {
          "id": "opt4",
          "text": "Chỉ tính phí trong khoảng 20h đến 21h30 (thời gian buổi livestream thực tế diễn ra trong khung đã thiết lập)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 103 minh họa cụ thể: đặt 15h–17h nhưng live 16h–17h thì chỉ tính phí 16h–17h. Tương tự ở đây chỉ tính từ 20h–21h30.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_124",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Slide 105, 'Quảng cáo Shop' (Quảng cáo Tìm Kiếm Shop) sẽ xuất hiện tại hai vị trí nào trên nền tảng Shopee?",
      "options": [
        {
          "id": "opt1",
          "text": "Trong mục Cài đặt tài khoản và trang Chính sách bảo mật"
        },
        {
          "id": "opt2",
          "text": "Chỉ xuất hiện ở trang thanh toán ngân hàng"
        },
        {
          "id": "opt3",
          "text": "Đầu trang kết quả Tìm kiếm và trong Trò chơi Trái cây (Ghé Shop nhận Nước)"
        },
        {
          "id": "opt4",
          "text": "Trên phiếu gửi hàng in bằng giấy nhiệt"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 105 nêu rõ Quảng cáo Shop làm nổi bật tên Shop, voucher và sản phẩm phù hợp ở đầu trang kết quả Tìm kiếm và trong Trò chơi Trái cây (Ghé Shop nhận Nước).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_125",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong Slide 109 về vi phạm Shopee Live, trường hợp nào sau đây sẽ bị xử lý theo mức độ 'Cảnh cáo nếu phát hiện vi phạm, và bị tắt livestream nếu vi phạm nhiều lần'?",
      "options": [
        {
          "id": "opt1",
          "text": "Quảng cáo dẫn khách sang giao dịch ở website ngoài Shopee"
        },
        {
          "id": "opt2",
          "text": "Bán hàng giả/nhái và hàng cấm theo pháp luật Việt Nam"
        },
        {
          "id": "opt3",
          "text": "Không có sản phẩm nào trong giỏ hàng livestream"
        },
        {
          "id": "opt4",
          "text": "Hình ảnh/cách ăn mặc không phù hợp, chế giễu/xúc phạm, ngôn ngữ thô tục, thông tin SP sai thực tế, yêu cầu khách để lại SĐT ở bình luận, nội dung không liên quan bán hàng, hoặc lỗi âm thanh/màn hình đen"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 109 gộp 7 nhóm lý do đầu vào mức xử phạt cảnh cáo trước và tắt live nếu tái phạm; trong khi các lỗi như ảnh bìa phản cảm, giỏ hàng lệch nội dung, không có SP trong giỏ, dẫn giao dịch ngoài... bị tắt live ngay hoặc khóa tính năng.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_126",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Tại sao Shopee cấm Người bán 'Yêu cầu khách để lại số điện thoại ở bình luận' trong lúc livestream (Slide 109)?",
      "options": [
        {
          "id": "opt1",
          "text": "Để bảo vệ dữ liệu cá nhân của người mua và ngăn chặn hành vi kéo khách ra giao dịch ngoài sàn Shopee"
        },
        {
          "id": "opt2",
          "text": "Vì hệ thống sẽ tự động gọi điện cho mọi số điện thoại"
        },
        {
          "id": "opt3",
          "text": "Vì bình luận trên Shopee Live không gõ được chữ số"
        },
        {
          "id": "opt4",
          "text": "Vì để tiết kiệm băng thông Internet"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Yêu cầu để lại SĐT vừa vi phạm bảo mật thông tin cá nhân người mua vừa dẫn tới rủi ro chốt đơn ngoài hệ thống bảo vệ của Shopee.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_127",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong công việc 'SAU LIVE' (Slide 111), ba đầu việc chính mà đội ngũ vận hành shop cần thực hiện ngay là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Xác nhận & đóng gói đơn đúng hạn; cắt clip highlight đăng lại (tái sử dụng nội dung); và xem số liệu để rút kinh nghiệm"
        },
        {
          "id": "opt2",
          "text": "Xóa toàn bộ video live và không xem báo cáo"
        },
        {
          "id": "opt3",
          "text": "Tắt shop đi ngủ 3 ngày không xử lý đơn"
        },
        {
          "id": "opt4",
          "text": "Hủy hết các đơn có giá trị thấp"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 111 nhấn mạnh hậu kỳ sau live gồm vận hành đơn hàng đúng hạn, tái sử dụng nội dung (cắt clip) và phân tích dữ liệu tối ưu cho phiên sau.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_128",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong bảng quản lý KOC (Slide 113), nguyên tắc thiết lập 'Hoa hồng' hợp lý cho KOC là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Đặt cố định 50% cho mọi sản phẩm bất chấp lỗ"
        },
        {
          "id": "opt2",
          "text": "Trả hoa hồng cho cả những đơn bị khách hủy trước khi giao"
        },
        {
          "id": "opt3",
          "text": "Đặt theo biên lợi nhuận của sản phẩm; có mức hoa hồng chung cho mọi KOC và mức hoa hồng riêng cho KOC chủ lực"
        },
        {
          "id": "opt4",
          "text": "Đặt 0% hoa hồng để KOC tự nguyện làm miễn phí"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 113 hướng dẫn đặt hoa hồng dựa trên biên lợi nhuận thực tế, phân tách mức chung (mở) và mức riêng (mục tiêu cho KOC chủ lực).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_129",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo bảng Slide 117 về 'Xu thưởng Đánh giá', nếu Người mua viết đánh giá ≥ 50 ký tự chỉ kèm ẢNH (hoặc chỉ kèm VIDEO, không đủ cả hai) tại shop có bật Xu thưởng Đánh giá 100 xu, tổng Xu Người mua nhận được là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "50 xu"
        },
        {
          "id": "opt2",
          "text": "300 xu"
        },
        {
          "id": "opt3",
          "text": "0 xu"
        },
        {
          "id": "opt4",
          "text": "200 xu (100 xu từ Shopee + 100 xu từ Shop)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Bảng Slide 117: ≥50 ký tự kèm ảnh HOẶC video nhận 100 xu Shopee + 100 xu Shop = 200 xu; kèm CẢ ảnh và video nhận 200 xu Shopee + 100 xu Shop = 300 xu.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_130",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong công cụ 'Giải Thưởng Của Shop' (Slide 121), hai loại giải thưởng mà Người mua có thể nhận được khi chơi Vòng quay may mắn của Shop là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Vé máy bay khứ hồi quốc tế"
        },
        {
          "id": "opt2",
          "text": "Mã giảm giá của Shop hoặc Shopee Xu (dùng để mua sản phẩm của Shop)"
        },
        {
          "id": "opt3",
          "text": "Điểm Sao Quả Tạ"
        },
        {
          "id": "opt4",
          "text": "Tiền mặt chuyển thẳng về tài khoản ngân hàng"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 121 nêu rõ giải thưởng của Vòng quay may mắn là Mã giảm giá của Shop hoặc Shopee Xu.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_131",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Khi thiết lập bộ sưu tập 'Top Sản Phẩm Nổi Bật' (Slide 122), người mua sẽ nhìn thấy bộ sưu tập này ở đâu và mẹo tối ưu của Shopee là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Nhìn thấy khi xem bất kỳ sản phẩm nào tại Shop; nên tạo các bộ sưu tập theo mùa (lễ hội, tựu trường) và thỉnh thoảng chuyển đổi giữa các bộ sưu tập, đồng thời sáng tạo ảnh bìa thu hút"
        },
        {
          "id": "opt2",
          "text": "Không nên thay đổi bộ sưu tập trong suốt 5 năm"
        },
        {
          "id": "opt3",
          "text": "Chỉ nhìn thấy khi khách đã hoàn tất thanh toán và thoát ứng dụng"
        },
        {
          "id": "opt4",
          "text": "Ảnh thu nhỏ trong bộ sưu tập phải là ảnh trắng không có sản phẩm"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 122 gợi ý tạo bộ sưu tập theo mùa/chiến dịch và xoay vòng linh hoạt, chú trọng ảnh bìa vì ảnh hiển thị trong Top SP nổi bật lấy trực tiếp từ ảnh bìa sản phẩm.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_132",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong Slide 131 về Phiếu giao hàng, ngoài 2 bản Phiếu gửi hàng, Shopee gợi ý Người bán in thêm chứng từ nào để hỗ trợ khâu nhặt hàng và đóng gói chính xác?",
      "options": [
        {
          "id": "opt1",
          "text": "Bản sao hợp đồng thuê nhà"
        },
        {
          "id": "opt2",
          "text": "Tờ khai thuế thu nhập cá nhân"
        },
        {
          "id": "opt3",
          "text": "Phiếu đóng gói hoặc phiếu xuất hàng"
        },
        {
          "id": "opt4",
          "text": "Giấy chứng nhận đăng ký kết hôn"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 131 khuyến nghị in thêm Phiếu đóng gói hoặc phiếu xuất hàng giúp nhân viên kho soạn đúng SKU, đúng số lượng và tránh giao nhầm.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_133",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Theo Slide 137, trong 4 tình huống quản lý 'Giao không thành công', tình huống 'Đã trả hàng' (kiện hàng đã giao lại cho Người bán) yêu cầu Người bán phải làm gì ngay khi nhận kiện hàng hoàn?",
      "options": [
        {
          "id": "opt1",
          "text": "Kiểm tra tình trạng kiện hàng và sản phẩm bên trong; nếu còn tốt thì bổ sung lại vào kho, nếu hư hỏng trong quá trình vận chuyển thì bấm nút Khiếu nại để yêu cầu Shopee bồi thường"
        },
        {
          "id": "opt2",
          "text": "Tự ý trừ tiền của shipper giao hoàn"
        },
        {
          "id": "opt3",
          "text": "Để nguyên trong góc kho 2 tháng sau mới mở ra kiểm tra"
        },
        {
          "id": "opt4",
          "text": "Bán ngay cho khách mới mà không cần kiểm tra xem bên trong có bị tráo/vỡ không"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Kiểm hàng hoàn ngay khi nhận giúp kịp thời nhập lại tồn kho hoặc gửi khiếu nại bồi thường trong thời hạn 3 ngày (bể vỡ/thiếu mất hàng).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_134",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Slide 139, ngoài hệ thống kho vận hiện đại và dịch vụ vận chuyển cao cấp, nhóm 'Dịch vụ hỗ trợ bán hàng xuất sắc' của FBS còn hỗ trợ Người bán những hạng mục nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Cấp vốn vay không lãi suất 10 tỷ đồng cho mọi shop"
        },
        {
          "id": "opt2",
          "text": "Tự sản xuất hàng hóa tại nhà máy của Shopee"
        },
        {
          "id": "opt3",
          "text": "Đội ngũ phát triển kinh doanh hỗ trợ thúc đẩy doanh số, hỗ trợ trang trí shop & cài đặt khuyến mãi, hỗ trợ chat với người mua và dịch vụ CSKH 24/7"
        },
        {
          "id": "opt4",
          "text": "Miễn toàn bộ thuế VAT cho doanh nghiệp"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 139 liệt kê 3 trụ cột của FBS: Hệ thống kho vận hiện đại (TP.HCM, Bắc Ninh), Dịch vụ vận chuyển cao cấp, và Dịch vụ hỗ trợ bán hàng & CSKH 24/7.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_135",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Doanh nghiệp X bán máy lọc không khí (kích thước 60 cm, nặng 8 kg, có giấy phép kinh doanh, chứng từ xuất xứ và xuất được hóa đơn VAT) có đủ điều kiện cơ bản để đăng ký kho FBS không? Ngược lại, doanh nghiệp Y bán áo khoác thời trang nữ thì sao (Slide 140)?",
      "options": [
        {
          "id": "opt1",
          "text": "Cả hai doanh nghiệp đều bị cấm dùng kho FBS"
        },
        {
          "id": "opt2",
          "text": "Cả hai doanh nghiệp đều đủ điều kiện gửi vào kho FBS"
        },
        {
          "id": "opt3",
          "text": "Doanh nghiệp Y đủ điều kiện còn Doanh nghiệp X bị cấm"
        },
        {
          "id": "opt4",
          "text": "Doanh nghiệp X đủ điều kiện cơ bản (≤150 cm, ≤100 kg, đủ giấy tờ); Doanh nghiệp Y không đủ điều kiện vì Thời trang nằm trong danh sách sản phẩm hạn chế của FBS"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Theo Slide 140, máy lọc không khí 60 cm / 8 kg và đủ chứng từ VAT đáp ứng tiêu chuẩn FBS, còn các mặt hàng thời trang nam nữ nằm trong danh sách hạn chế của FBS.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_136",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong Trợ lý Chat của Shopee (Slide 142), sau khi Người mua đã nhận được 1 'Tin nhắn tự động tiêu chuẩn', hệ thống sẽ không gửi lặp lại tin nhắn tự động khác cho Người mua đó trong khoảng thời gian bao lâu?",
      "options": [
        {
          "id": "opt1",
          "text": "Trong vòng 30 ngày"
        },
        {
          "id": "opt2",
          "text": "Trong vòng 24 giờ"
        },
        {
          "id": "opt3",
          "text": "Gửi lặp lại sau mỗi tin nhắn khách gửi"
        },
        {
          "id": "opt4",
          "text": "Trong vòng 5 phút"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 142 quy định chu kỳ chống làm phiền: sau khi nhận 1 Tin nhắn tự động tiêu chuẩn, người mua sẽ không nhận tin nhắn tự động khác trong vòng 24 giờ.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_137",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Tính năng 'Tin nhắn nhanh' (Quick Replies) trong Trợ lý Chat (Slide 142 & 147) giúp nhân viên chăm sóc khách hàng giải quyết bài toán nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Lưu sẵn các mẫu câu trả lời cho các thắc mắc phổ biến (hướng dẫn chọn size, chính sách đổi trả, thời gian giao...) để phản hồi nhanh chóng, chuyên nghiệp và tăng tỷ lệ phản hồi chat"
        },
        {
          "id": "opt2",
          "text": "Tự động chặn những khách hàng hỏi nhiều"
        },
        {
          "id": "opt3",
          "text": "Thay thế hoàn toàn chức năng in phiếu gửi hàng"
        },
        {
          "id": "opt4",
          "text": "Gửi tin nhắn quảng cáo hàng loạt cho 100.000 người lạ"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Tin nhắn nhanh giúp rút ngắn thời gian phản hồi chat, đảm bảo thông tin tư vấn đồng nhất và nâng cao tỷ lệ chuyển đổi từ chat.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_138",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong Slide 152 về 'Tăng số tiền mua trung bình cho một khách hàng (AOV)', phương pháp 'Bố trí sản phẩm theo phương pháp của siêu thị' có nghĩa là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Sắp xếp hiển thị các sản phẩm bổ trợ, tiện ích xuất hiện ngẫu hứng và thuận tiện để khêu gợi thêm nhu cầu mua sắm của khách (như mua kèm deal sốc, top sản phẩm nổi bật)"
        },
        {
          "id": "opt2",
          "text": "Bắt buộc khách phải mua đủ 10 sản phẩm mới được thanh toán"
        },
        {
          "id": "opt3",
          "text": "Chỉ bán thực phẩm tươi sống"
        },
        {
          "id": "opt4",
          "text": "Giấu hết sản phẩm bán chạy vào trang cuối cùng"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 152 mô tả rõ: bố trí sản phẩm xuất hiện ngẫu hứng và tiện lợi để khêu gợi nhu cầu mua thêm, tương tự cách siêu thị đặt kẹo/phụ kiện ở quầy thu ngân.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_139",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong danh sách giải pháp 'Tăng lần quay lại mua hàng' (Slide 153), mô hình 'Thiết lập hệ thống đặt hàng tự động / bán sản phẩm theo dạng thành viên và gửi hàng theo định kỳ' phù hợp nhất với nhóm sản phẩm nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Bất động sản và ô tô hạng sang"
        },
        {
          "id": "opt2",
          "text": "Sản phẩm tiêu dùng định kỳ, vòng đời ngắn như cà phê, sữa, tã bỉm, thức ăn thú cưng, mỹ phẩm chăm sóc da hằng ngày"
        },
        {
          "id": "opt3",
          "text": "Tủ lạnh cỡ lớn dùng 10 năm mới thay"
        },
        {
          "id": "opt4",
          "text": "Đồ lưu niệm chỉ mua một lần trong đời"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Mô hình subscription/đặt hàng định kỳ tối ưu cho các mặt hàng tiêu dùng lặp lại đều đặn theo chu kỳ tháng/quý.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_140",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo bảng so sánh Shopee và TikTok Shop (Slide 155), nguồn traffic chính của Shopee và TikTok Shop lần lượt là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Shopee: Tìm kiếm, khuyến mãi, quảng cáo trong sàn; TikTok Shop: Video ngắn, LIVE và KOC"
        },
        {
          "id": "opt2",
          "text": "Shopee: Chỉ từ email; TikTok Shop: Chỉ từ báo in"
        },
        {
          "id": "opt3",
          "text": "Shopee: Video ngắn; TikTok Shop: Tìm kiếm từ khóa truyền thống"
        },
        {
          "id": "opt4",
          "text": "Cả hai sàn đều có 100% traffic từ công cụ tìm kiếm Google"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 155 đối chiếu rõ: Shopee lấy traffic chính từ tìm kiếm, khuyến mãi và ads nội sàn; TikTok Shop lấy traffic chính từ video ngắn, LIVE và KOC.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_141",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong 4 kênh bán trên TikTok Shop (Slide 156), kênh 'Video gắn giỏ hàng' hoạt động như thế nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ phát trực tiếp không lưu lại video"
        },
        {
          "id": "opt2",
          "text": "Hiển thị danh sách văn bản thuần không có hình ảnh"
        },
        {
          "id": "opt3",
          "text": "Đăng video ngắn có gắn liên kết sản phẩm trực tiếp trên video để người xem có thể bấm mua ngay trong lúc xem mà không cần thoát luồng giải trí"
        },
        {
          "id": "opt4",
          "text": "Gửi file video qua email cho từng khách hàng"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Video gắn giỏ hàng rút ngắn tối đa hành trình từ khám phá (Discovery) đến chốt đơn (Conversion) ngay trong lúc người dùng lướt video.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_142",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Một shop trên TikTok Shop gửi mẫu thử miễn phí cho 30 creator để làm video gắn giỏ hàng. Theo Slide 157 & 113, để tránh lãng phí mẫu thử, shop cần làm gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Lọc creator có tệp người xem phù hợp & tương tác thật trước khi duyệt mẫu, quản lý gửi mẫu có kiểm soát và theo dõi đơn hàng/doanh thu/tỷ lệ hoàn theo từng creator"
        },
        {
          "id": "opt2",
          "text": "Gửi mẫu cho bất kỳ tài khoản nào yêu cầu mà không cần kiểm tra lịch sử đăng bài"
        },
        {
          "id": "opt3",
          "text": "Không cần theo dõi xem creator có đăng video hay tạo ra đơn hàng không"
        },
        {
          "id": "opt4",
          "text": "Chỉ gửi mẫu cho các tài khoản không xác thực danh tính"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Quản lý KOC/Creator chuyên nghiệp yêu cầu sàng lọc đúng tệp, kiểm soát việc gửi mẫu thử và đo lường hiệu quả đơn hàng cũng như tỷ lệ hoàn theo từng creator.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_143",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "HARD",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Một shop Mall trên TikTok Shop bán sản phẩm giá 500.000đ (hoa hồng nền tảng 6,05%, phí giao dịch 6%, phí xử lý đơn 3.000đ, thuế khấu trừ 1,5%, chưa tính affiliate). Tổng chi phí sàn và thuế trên mỗi đơn hàng thành công là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "60.500đ"
        },
        {
          "id": "opt2",
          "text": "33.000đ"
        },
        {
          "id": "opt3",
          "text": "50.000đ"
        },
        {
          "id": "opt4",
          "text": "70.750đ"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Tổng % = 6,05% + 6% + 1,5% = 13,55% × 500.000 = 67.750đ. Cộng phí xử lý đơn 3.000đ = 70.750đ.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_144",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trên Slide 159, bốn góc độ thảo luận khi quyết định đưa cùng một sản phẩm của nhóm lên bán ở Shopee hay TikTok Shop gồm những tiêu chí nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Khách hàng, Nội dung, Chi phí và Giao hàng"
        },
        {
          "id": "opt2",
          "text": "Chỉ dựa vào cảm tính cá nhân của nhóm trưởng"
        },
        {
          "id": "opt3",
          "text": "Chỉ xét duy nhất mức phí rút tiền"
        },
        {
          "id": "opt4",
          "text": "Màu logo, Tên giám đốc, Số năm thành lập và Địa chỉ trụ sở"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 159 đặt 4 trụ cột so sánh thực tế để chọn sàn: Khách hàng (hành vi tìm kiếm vs khám phá), Nội dung (khả năng làm video/live), Chi phí (biểu phí, affiliate, ads) và Giao hàng (vận hành, hoàn đơn).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_145",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Theo Slide 62, vì sao quy tắc đặt tên sản phẩm Shopee yêu cầu 'Nếu sử dụng kèm thương hiệu nước ngoài thì phần tên phải bao gồm tiếng Việt đi kèm mô tả ngắn gọn' (ví dụ: Nước hoa Chanel Chance)?",
      "options": [
        {
          "id": "opt1",
          "text": "Để tăng độ dài tiêu đề lên 500 ký tự"
        },
        {
          "id": "opt2",
          "text": "Vì hệ thống Shopee không cho phép gõ chữ cái Latinh"
        },
        {
          "id": "opt3",
          "text": "Vì pháp luật cấm ghi tên thương hiệu nước ngoài"
        },
        {
          "id": "opt4",
          "text": "Để Người mua tại Việt Nam hiểu rõ loại sản phẩm và giúp sản phẩm dễ hiển thị khi khách tìm kiếm bằng từ khóa tiếng Việt"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Kết hợp từ khóa loại sản phẩm tiếng Việt + thương hiệu (VD: Nước hoa Chanel Chance) vừa đúng chuẩn SEO tìm kiếm vừa giúp khách hiểu ngay sản phẩm là gì.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_146",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo bảng Slide 66, tên sản phẩm 'Bóng đèn Philips Ecobright LEDBulb 8W E27 A60 3000K - Ánh sáng vàng' minh họa cho cấu trúc đặt tên chuẩn của ngành hàng nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Nhà cửa & Đời sống (Loại + Thương hiệu + Thông tin cụ thể như kích cỡ, chất liệu, màu sắc, khối lượng/dung tích)"
        },
        {
          "id": "opt2",
          "text": "Mẹ & Bé"
        },
        {
          "id": "opt3",
          "text": "Giày dép"
        },
        {
          "id": "opt4",
          "text": "Thời trang nữ"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 66 dùng ví dụ bóng đèn Philips cho ngành Nhà cửa & Đời sống.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_147",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Slide 66, tên sản phẩm 'Giày cao gót nữ Vascara màu đen' tuân theo cấu trúc chuẩn của ngành Giày dép là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Tên Shop + Giá gốc + Giảm giá"
        },
        {
          "id": "opt2",
          "text": "Loại + Thương hiệu + (Giới tính) + Model + (Màu sắc)"
        },
        {
          "id": "opt3",
          "text": "Loại + Dung lượng pin + Model"
        },
        {
          "id": "opt4",
          "text": "Loại + Kích thước màn hình + CPU"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 66 quy định cấu trúc ngành Giày dép: Loại + Thương hiệu + (Giới tính) + Model + (Màu sắc).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_148",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Theo Slide 68, nguyên tắc đồng nhất thông tin khi đăng bán sản phẩm trên Shopee đòi hỏi những yếu tố nào phải trùng khớp với nhau?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ cần trùng khớp tên shop với tên giám đốc"
        },
        {
          "id": "opt2",
          "text": "Tên sản phẩm, thông tin mô tả, hình ảnh, thuộc tính, giá và tình trạng sản phẩm"
        },
        {
          "id": "opt3",
          "text": "Chỉ cần hình ảnh đẹp, còn thông tin mô tả và giá có thể khác nhau"
        },
        {
          "id": "opt4",
          "text": "Không cần trùng khớp giữa hình ảnh và phân loại hàng"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 68 nhấn mạnh mọi thông tin (Tên, mô tả, hình ảnh, thuộc tính, giá, tình trạng) phải rõ ràng và trùng khớp để tránh gây hiểu lầm và khiếu nại.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_149",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Theo Slide 67, khi viết mô tả sản phẩm cho một 'Combo gồm nhiều sản phẩm', Người bán phải đảm bảo yêu cầu nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ mô tả 1 sản phẩm đắt nhất trong combo"
        },
        {
          "id": "opt2",
          "text": "Ghi số điện thoại cá nhân để khách gọi hỏi từng món"
        },
        {
          "id": "opt3",
          "text": "Bỏ trống phần mô tả để tạo sự bất ngờ cho khách"
        },
        {
          "id": "opt4",
          "text": "Liệt kê đầy đủ thông tin của từng sản phẩm có trong combo đó"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 67 quy định rõ: Nếu là Combo gồm nhiều sản phẩm thì phải liệt kê đầy đủ thông tin của từng sản phẩm có trong đó.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_150",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Một shop mới trên Shopee muốn thực hiện chiến lược 'Tăng Tỷ lệ chuyển đổi' (Slide 151) kết hợp 'Xu thưởng Đánh giá' (Slide 117). Giải pháp phối hợp nào mang lại hiệu quả cao nhất?",
      "options": [
        {
          "id": "opt1",
          "text": "Quay video thực tế trước/sau sử dụng, cam kết chính sách bảo hành/hoàn tiền rõ ràng, đồng thời bật Xu thưởng Đánh giá để nhanh chóng tích lũy ≥ 20 đánh giá chất lượng có ảnh và video"
        },
        {
          "id": "opt2",
          "text": "Tắt tính năng chat để không mất thời gian trả lời khách"
        },
        {
          "id": "opt3",
          "text": "Tự đặt 30 đơn ảo rồi tự viết đánh giá 5 sao"
        },
        {
          "id": "opt4",
          "text": "Tăng giá lên gấp đôi rồi gắn chữ 'Bán chạy nhất' vào tên sản phẩm"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Phối hợp nội dung trực quan (video thực tế), chính sách đảm bảo uy tín và Xu thưởng Đánh giá giúp đạt mốc ≥20 review chất lượng (tăng tới 25% CR) một cách hợp lệ.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_151",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Một shop chạy 'Quảng cáo Livestream Shopee' đạt 50.000 lượt hiển thị với mức CPM trung bình là 18.000đ. Tổng chi phí quảng cáo cho phiên livestream này là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "900.000đ"
        },
        {
          "id": "opt2",
          "text": "90.000đ"
        },
        {
          "id": "opt3",
          "text": "9.000.000đ"
        },
        {
          "id": "opt4",
          "text": "1.800.000đ"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Chi phí = (50.000 / 1.000) × 18.000đ = 50 × 18.000đ = 900.000đ.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_152",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Trong tháng, một shop có 5 lần rút tiền thủ công ('Thanh toán không định kỳ') thay vì dùng 'Thanh toán định kỳ' miễn phí. Theo biểu phí Slide 20, shop đã tốn bao nhiêu tiền phí rút tiền không cần thiết?",
      "options": [
        {
          "id": "opt1",
          "text": "15.000đ"
        },
        {
          "id": "opt2",
          "text": "0đ"
        },
        {
          "id": "opt3",
          "text": "110.000đ"
        },
        {
          "id": "opt4",
          "text": "55.000đ (5 × 11.000đ)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Thanh toán không định kỳ mất 11.000đ/lần ⇒ 5 lần tốn 55.000đ; nếu cài Thanh toán định kỳ (1 hoặc 2 lần/tháng) sẽ được miễn phí.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_153",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong quy định về logo của Người bán trên Shopee (Slide 45), hành vi nào sau đây là HỢP LỆ?",
      "options": [
        {
          "id": "opt1",
          "text": "Chèn hình linh vật của Shopee vào góc logo shop để gây chú ý"
        },
        {
          "id": "opt2",
          "text": "Sử dụng logo riêng do thương hiệu/shop tự thiết kế, không chứa hình ảnh bản quyền của Shopee và không tự gắn nhãn Mall/Yêu thích"
        },
        {
          "id": "opt3",
          "text": "Lấy hình ảnh chiến dịch khuyến mãi của Shopee làm logo"
        },
        {
          "id": "opt4",
          "text": "Tự gắn chữ 'Shop Yêu Thích+' vào ảnh đại diện dù chưa đạt chuẩn"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Shop chỉ được dùng logo hợp pháp của chính mình, không xâm phạm bản quyền hình ảnh/linh vật/nhãn chứng nhận của Shopee.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_154",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong công cụ 'Trang Trí Shop' phiên bản máy tính (Slide 51), bước cuối cùng (số 9) để bản thiết kế chính thức hiển thị tới khách hàng là nút nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Bảng phác thảo"
        },
        {
          "id": "opt2",
          "text": "Bản mẫu"
        },
        {
          "id": "opt3",
          "text": "Xem trước"
        },
        {
          "id": "opt4",
          "text": "Áp dụng ngay"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 51 liệt kê 9 mục: (7) Xem trước, (8) Lưu (lưu nháp để sửa), và (9) Áp dụng ngay để hoàn tất xuất bản giao diện Trang Trí Shop.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_155",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Công cụ 'Danh mục của Shop' (Slide 55) trên Kênh Người Bán Shopee có tác dụng chính gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Thay đổi ngành hàng gốc của toàn sàn Shopee"
        },
        {
          "id": "opt2",
          "text": "Tự động đóng gói hàng hóa theo từng nhóm"
        },
        {
          "id": "opt3",
          "text": "Phân nhóm các sản phẩm trong gian hàng theo chủ đề/dòng hàng rõ ràng (VD: Hàng mới về, Combo tiết kiệm, Sản phẩm bán chạy...) giúp khách dễ tìm kiếm và duyệt mua"
        },
        {
          "id": "opt4",
          "text": "Quản lý lương thưởng của nhân viên"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Danh mục của Shop giúp sắp xếp gian hàng khoa học, tăng thời gian khách ở lại shop và kích thích xem thêm nhiều sản phẩm.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_156",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Theo tiêu chuẩn ảnh sản phẩm Shopee (Slide 60), vì sao người bán nên 'Tránh thêm quá nhiều văn bản và hình ảnh khác vào trong hình sản phẩm' và 'Hạn chế cắt ảnh, không làm biến dạng tỷ lệ'?",
      "options": [
        {
          "id": "opt1",
          "text": "Để hình ảnh có dung lượng nhỏ hơn 1 KB"
        },
        {
          "id": "opt2",
          "text": "Vì ảnh có chữ sẽ bị xóa khỏi điện thoại của người mua"
        },
        {
          "id": "opt3",
          "text": "Vì Shopee không hỗ trợ định dạng ảnh PNG"
        },
        {
          "id": "opt4",
          "text": "Để sản phẩm và thương hiệu hiện rõ ràng, trung thực, chuyên nghiệp, tăng độ tin cậy và tỷ lệ nhấp (CTR) trên màn hình điện thoại nhỏ"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Ảnh rõ nét trên nền sáng, sản phẩm chiếm ≥70% khung hình, không rối chữ giúp nổi bật trên giao diện mobile và tránh cảm giác kém chất lượng.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_157",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Một nhóm sinh viên thực hành đặt tên sản phẩm (Slide 64) cho một chiếc kính cường lực cho iPhone 15. Theo công thức Slide 66 (Loại + Thương hiệu + Loại màn hình bảo vệ + [cho] + sản phẩm tương thích), tên nào dưới đây đạt chuẩn Checklist chấm chéo?",
      "options": [
        {
          "id": "opt1",
          "text": "Cường lực $$$ #xuhuong #sale"
        },
        {
          "id": "opt2",
          "text": "Kính cường lực Nillkin 9D chống nhìn trộm cho iPhone 15"
        },
        {
          "id": "opt3",
          "text": "Kinh cuong luc iPhone 15 hang fake loai 1"
        },
        {
          "id": "opt4",
          "text": "KÍNH CƯỜNG LỰC SIÊU RẺ 1K CHỐNG VỠ TUYỆT ĐỐI CHO IP15 🔥🔥🔥"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Đáp án đúng đáp ứng đủ 5 tiêu chí Checklist Slide 64: tiếng Việt có dấu, đủ thành phần công thức, không viết hoa toàn bộ, không spam ký hiệu/emoji và không lời quảng cáo chủ quan.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_158",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Trong Slide 68 về Mô tả sản phẩm, việc 'Gắn hashtag' ở cuối mô tả cần tuân thủ lưu ý gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Gắn hashtag '#hangnhai #sieure' để dễ tìm"
        },
        {
          "id": "opt2",
          "text": "Gắn hashtag chứa số điện thoại và link Facebook cá nhân"
        },
        {
          "id": "opt3",
          "text": "Gắn 100 hashtag của các thương hiệu xa xỉ không liên quan để câu view"
        },
        {
          "id": "opt4",
          "text": "Gắn đúng hashtag liên quan trực tiếp đến sản phẩm đang bán, không spam từ khóa không liên quan và không chứa từ khóa fake/nhái"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 68 quy định gắn đúng hashtag liên quan sản phẩm, tuyệt đối không spam từ khóa hay chứa từ fake/nhái.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_159",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong quy định NĐ 81/2018/NĐ-CP và NĐ 128/2024/NĐ-CP (Slide 88), trường hợp đặc biệt nào doanh nghiệp ĐƯỢC PHÉP khuyến mãi giảm giá lên tới tối đa 100% thay vì bị giới hạn trần 50%?",
      "options": [
        {
          "id": "opt1",
          "text": "Vào mọi ngày thứ Hai trong năm"
        },
        {
          "id": "opt2",
          "text": "Khi shop tự ý tăng giá gấp 3 lần trước đó 1 ngày"
        },
        {
          "id": "opt3",
          "text": "Khi tham gia các chương trình khuyến mại tập trung do cơ quan nhà nước có thẩm quyền tổ chức"
        },
        {
          "id": "opt4",
          "text": "Khi shop có dưới 5 sản phẩm"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 88 cập nhật NĐ 128/2024/NĐ-CP: trần 50% vẫn áp dụng với khuyến mại thông thường; chương trình khuyến mại tập trung do cơ quan nhà nước tổ chức được giảm tối đa 100%.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_160",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Công cụ 'Mua Kèm Deal Sốc' (Slide 90) có thể được thiết lập dưới hai hình thức phổ biến nào trên Shopee?",
      "options": [
        {
          "id": "opt1",
          "text": "Mua kèm sản phẩm phụ với giá ưu đãi giảm sâu, hoặc Mua sản phẩm chính được Tặng quà 0đ khi đạt điều kiện"
        },
        {
          "id": "opt2",
          "text": "Chỉ áp dụng cho đơn hàng thanh toán bằng tiền mặt ngoài sàn"
        },
        {
          "id": "opt3",
          "text": "Chỉ dùng để đổi địa chỉ giao hàng"
        },
        {
          "id": "opt4",
          "text": "Chỉ dùng để tăng giá sản phẩm chính lên 200%"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Mua Kèm Deal Sốc cho phép mua kèm sản phẩm bổ trợ với giá ưu đãi hoặc tặng quà kèm khi mua sản phẩm chính, giúp tăng mạnh AOV và CR.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_161",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Sự khác biệt giữa 'Mã Giảm Giá Toàn Shop' và 'Mã Giảm Giá Sản Phẩm' trong công cụ Mã Giảm Giá Của Shop (Slide 95) là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Mã Toàn Shop do Shopee trả tiền 100%, còn Mã Sản Phẩm do khách trả"
        },
        {
          "id": "opt2",
          "text": "Không thể tạo đồng thời hai loại mã này"
        },
        {
          "id": "opt3",
          "text": "Mã Sản Phẩm không thể đặt giá trị đơn hàng tối thiểu"
        },
        {
          "id": "opt4",
          "text": "Mã Toàn Shop áp dụng cho mọi sản phẩm trong gian hàng (phù hợp tăng đơn chung/AOV toàn shop), còn Mã Sản Phẩm chỉ áp dụng cho danh sách sản phẩm chỉ định (phù hợp đẩy hàng chủ lực hoặc xả tồn kho)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Tùy mục tiêu (tăng tổng đơn toàn shop hay đẩy tồn kho 1 nhóm SKU cụ thể), người bán chọn Mã Toàn Shop hoặc Mã Sản Phẩm với ngưỡng đơn tối thiểu hợp lý.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_162",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Công cụ 'Ưu Đãi Follower' (Slide 96) giúp giải quyết mục tiêu dài hạn nào cho gian hàng trên Shopee?",
      "options": [
        {
          "id": "opt1",
          "text": "Tự động chuyển shop thường thành Shopee Mall"
        },
        {
          "id": "opt2",
          "text": "Miễn thuế TNCN 0,5%"
        },
        {
          "id": "opt3",
          "text": "Tăng nhanh lượng Người theo dõi (Followers) để mở rộng tệp khách hàng tiềm năng nhận thông báo khi shop livestream, ra sản phẩm mới hoặc chạy khuyến mãi"
        },
        {
          "id": "opt4",
          "text": "Giảm cân nặng của kiện hàng khi giao"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Tăng tệp Followers tạo ra tài sản kênh thuộc sở hữu trong sàn giúp kéo traffic quay lại miễn phí cho các chiến dịch tiếp theo.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_163",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong hệ thống Quảng cáo Shopee (Slide 99–105), ba nhóm hình thức quảng cáo được giới thiệu trong bài giảng gồm những gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Quảng cáo báo giấy, Quảng cáo truyền hình và Quảng cáo xe buýt"
        },
        {
          "id": "opt2",
          "text": "Quảng cáo gửi thư tay và Telemarketing"
        },
        {
          "id": "opt3",
          "text": "Quảng cáo Dịch vụ hiển thị sản phẩm (Sản phẩm), Quảng cáo Livestream và Quảng cáo Shop (Tìm kiếm Shop)"
        },
        {
          "id": "opt4",
          "text": "Chỉ có duy nhất Quảng cáo Livestream"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 99–105 trình bày 3 nhóm quảng cáo chính trên Shopee Ads: Dịch vụ hiển thị sản phẩm, Quảng cáo Livestream và Quảng cáo Shop.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_164",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Tại sao 'Quảng cáo Tìm Kiếm Shop' (Slide 105) lại đặc biệt hiệu quả với các gian hàng đã có bộ nhận diện thương hiệu tốt hoặc đang bán dòng sản phẩm chuyên sâu?",
      "options": [
        {
          "id": "opt1",
          "text": "Vì quảng cáo hiển thị nổi bật tên Shop, voucher của Shop, hình ảnh tùy chỉnh và dòng giới thiệu ngay đầu trang kết quả Tìm kiếm, dẫn thẳng khách vào trang chủ gian hàng"
        },
        {
          "id": "opt2",
          "text": "Vì chỉ hiển thị khi khách tắt kết nối Internet"
        },
        {
          "id": "opt3",
          "text": "Vì quảng cáo này tự động ẩn toàn bộ sản phẩm của đối thủ khỏi Shopee"
        },
        {
          "id": "opt4",
          "text": "Vì quảng cáo này miễn phí cho tất cả shop mới tạo chưa có đánh giá nào"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Quảng cáo Shop chiếm vị trí đầu trang kết quả tìm kiếm với banner/slogan/voucher riêng, giúp xây dựng nhận diện gian hàng và kéo khách vào xem toàn bộ danh mục.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_165",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Tính năng 'Shopee Video' (Slide 115) được Shopee phát triển nhằm đón đầu xu hướng nào của TMĐT hiện đại?",
      "options": [
        {
          "id": "opt1",
          "text": "Xu hướng loại bỏ hoàn toàn hình ảnh sản phẩm"
        },
        {
          "id": "opt2",
          "text": "Xu hướng mua hàng qua điện thoại bàn"
        },
        {
          "id": "opt3",
          "text": "Xu hướng Video Commerce / Shoppertainment (mua sắm kết hợp giải trí qua video ngắn gắn giỏ hàng trực tiếp trong ứng dụng)"
        },
        {
          "id": "opt4",
          "text": "Xu hướng đọc báo in truyền thống"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Shopee Video giúp người bán tạo video ngắn gắn sản phẩm/voucher để thu hút traffic khám phá tự nhiên ngay trên nền tảng Shopee.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_166",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong Slide 109–110 về vi phạm Shopee Live, nếu Người bán phát hiện 'Ảnh bìa livestream bị đánh dấu không phù hợp' khiến phiên live bị tắt, thao tác khắc phục đúng là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Thao tác tạo lại livestream, vào mục 'Thêm ảnh bìa' để thay đổi hình ảnh hợp lệ rồi mới phát lại"
        },
        {
          "id": "opt2",
          "text": "Chèn số điện thoại vào tiêu đề livestream"
        },
        {
          "id": "opt3",
          "text": "Giữ nguyên ảnh bìa cũ và mở thêm 3 tài khoản phụ để phát cùng lúc"
        },
        {
          "id": "opt4",
          "text": "Bỏ trống giỏ hàng sản phẩm rồi phát lại"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 109 hướng dẫn cụ thể: nếu ảnh bìa không phù hợp làm tắt live, người bán thao tác lại livestream và vào mục 'Thêm ảnh bìa' để đổi ảnh chuẩn quy định.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_167",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Theo Slide 109, lỗi 'Sản phẩm trong giỏ hàng không đúng với nội dung livestream' được xử lý như thế nào và cần khắc phục ở mục nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Shopee chỉ gửi email nhắc nhở vào cuối tháng"
        },
        {
          "id": "opt2",
          "text": "Không bị xử lý nếu sản phẩm có giá dưới 100.000đ"
        },
        {
          "id": "opt3",
          "text": "Hệ thống tự động xóa toàn bộ sản phẩm của shop"
        },
        {
          "id": "opt4",
          "text": "Livestream sẽ bị tắt khi vi phạm; người bán phải vào mục 'Thêm sản phẩm liên quan' để chọn đúng các sản phẩm sẽ giới thiệu trước khi bắt đầu"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Sản phẩm gắn trong giỏ hàng phải khớp với nội dung đang livestream để tránh gây hiểu lầm cho người xem; vi phạm sẽ bị tắt live.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_168",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Luật TMĐT 2025 (Điều 25, 26 – Slide 114), yêu cầu pháp lý bắt buộc đối với 'Người tiếp thị liên kết (Affiliate/KOC)' là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Không được phép nhận hoa hồng từ sàn TMĐT"
        },
        {
          "id": "opt2",
          "text": "Phải có bằng thạc sĩ quản trị kinh doanh"
        },
        {
          "id": "opt3",
          "text": "Phải tự sản xuất hàng hóa đang quảng bá"
        },
        {
          "id": "opt4",
          "text": "Phải được xác thực danh tính"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Điều 25, 26 Luật TMĐT 2025 quy định rõ người tiếp thị liên kết phải được xác thực danh tính.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_169",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Một KOC nhận lời livestream bán thực phẩm chức năng cho một shop, nhưng shop không cung cấp được giấy tờ chứng minh chất lượng và văn bản xác nhận nội dung quảng cáo. Theo Luật TMĐT 2025 (Slide 114), hành động đúng pháp luật của KOC là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Từ chối bán/livestream sản phẩm đó vì theo Điều 24 người livestream có nghĩa vụ từ chối khi người bán không cung cấp giấy tờ hợp pháp"
        },
        {
          "id": "opt2",
          "text": "Tự viết giấy chứng nhận rồi giơ lên màn hình"
        },
        {
          "id": "opt3",
          "text": "Chỉ nói công dụng qua bình luận thay vì nói bằng miệng"
        },
        {
          "id": "opt4",
          "text": "Vẫn livestream bình thường và nói khách hàng tự chịu trách nhiệm"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Theo Điều 23–24 và Điều 22 khoản 6 Luật TMĐT 2025, hàng phải xác nhận quảng cáo mà chưa có xác nhận hoặc thiếu giấy tờ hợp pháp thì người live phải từ chối bán và sàn buộc phải dừng live.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_170",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong 4 nhóm chỉ số đo hiệu quả một phiên live (Slide 112), hai chỉ số 'Số người xem cùng lúc cao nhất (Peak viewers)' và 'Thời gian xem trung bình' thuộc nhóm chỉ số nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Nhóm Logistics"
        },
        {
          "id": "opt2",
          "text": "Nhóm Bán hàng"
        },
        {
          "id": "opt3",
          "text": "Nhóm Thu hút"
        },
        {
          "id": "opt4",
          "text": "Nhóm Tương tác"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 112 xếp Lượt xem, Số người xem cùng lúc cao nhất và Thời gian xem trung bình vào nhóm Thu hút.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_171",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "ANALYZE",
      "cloCode": "CLO3",
      "content": "Một buổi livestream có lượt xem rất cao (20.000 lượt xem) và bình luận sôi nổi, nhưng tỷ lệ nhấp vào sản phẩm rất thấp (0,5%) và rất ít đơn hàng. Nguyên nhân nhiều khả năng nhất nằm ở đâu?",
      "options": [
        {
          "id": "opt1",
          "text": "Nội dung live giải trí tốt nhưng thiếu kịch bản kêu gọi hành động (CTA), ghim sản phẩm chậm, ưu đãi riêng cho live chưa hấp dẫn hoặc tệp người xem không khớp sản phẩm"
        },
        {
          "id": "opt2",
          "text": "Do người live có giọng nói quá rõ ràng"
        },
        {
          "id": "opt3",
          "text": "Do ánh sáng trong phòng live quá đẹp"
        },
        {
          "id": "opt4",
          "text": "Do shop có quá nhiều hàng tồn kho"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Thu hút & Tương tác cao nhưng Tỷ lệ nhấp SP và Chuyển đổi thấp cho thấy điểm gãy ở khâu dẫn dắt bán hàng (CTA, ghim sản phẩm, ưu đãi độc quyền trên live hoặc lệch tệp khách).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_172",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong công cụ 'Quản lý đánh giá' trên Kênh Người Bán (Slide 149), việc Người bán phản hồi chuyên nghiệp, lịch sự các đánh giá (đặc biệt là đánh giá chưa hài lòng) mang lại lợi ích gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Không có bất kỳ tác dụng nào vì khách mới không đọc phản hồi của shop"
        },
        {
          "id": "opt2",
          "text": "Thể hiện thái độ cầu thị, xây dựng niềm tin cho các khách hàng mới đọc review sau này và tránh bị phạt 2 điểm Sao Quả Tạ vì dùng từ ngữ phản cảm"
        },
        {
          "id": "opt3",
          "text": "Giúp giảm phí cố định ngành hàng xuống 1%"
        },
        {
          "id": "opt4",
          "text": "Giúp tự động xóa bỏ hoàn toàn đánh giá 1 sao khỏi hệ thống"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Khách hàng mới luôn xem cách shop xử lý sự cố trong phần phản hồi đánh giá; thái độ chuyên nghiệp giúp bảo vệ uy tín và tránh vi phạm Sao Quả Tạ.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_173",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong Slide 127 về Vòng đời đơn hàng trên Shopee, sự khác nhau giữa 'Đơn hủy' và 'Giao không thành công' là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Đơn hủy xảy ra sau khi khách đã dùng sản phẩm 5 ngày; Giao không thành công xảy ra trước khi khách đặt hàng"
        },
        {
          "id": "opt2",
          "text": "Đơn hủy xảy ra trước khi đơn được giao hoàn tất cho đơn vị vận chuyển (hoặc được shop chấp thuận hủy); Giao không thành công xảy ra khi ĐVVC đã lấy hàng đi giao nhưng không giao được cho người mua và phải hoàn hàng về shop"
        },
        {
          "id": "opt3",
          "text": "Giao không thành công không bao giờ phát sinh chi phí đóng gói hay rủi ro hư hỏng"
        },
        {
          "id": "opt4",
          "text": "Hai trạng thái này hoàn toàn giống nhau và không phát sinh dòng hàng ngược"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 127 phân biệt rõ: Đơn hủy (trước khi giao cho ship), Giao không thành công (ĐVVC không giao được → hoàn về shop), và Trả hàng/Hoàn tiền (sau khi đã giao).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_174",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Theo Slide 137, những nguyên nhân phổ biến nào khiến kiện hàng rơi vào trạng thái 'Trả hàng không thành công' (ĐVVC không thể giao lại hàng hoàn cho Shop)?",
      "options": [
        {
          "id": "opt1",
          "text": "Không có người nhận kiện hàng tại kho shop, địa chỉ lấy/trả hàng không chính xác hoặc cửa hàng/văn phòng của Người bán đóng cửa"
        },
        {
          "id": "opt2",
          "text": "Sản phẩm có giá trị nhỏ hơn 50.000đ"
        },
        {
          "id": "opt3",
          "text": "Khách hàng thanh toán bằng Ví ShopeePay"
        },
        {
          "id": "opt4",
          "text": "Shop có quá nhiều đánh giá 5 sao"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 137 nêu 3 nguyên nhân phổ biến: không có người nhận, địa chỉ không chính xác, hoặc cửa hàng/văn phòng đóng cửa.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_175",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Một kiện hàng hoàn từ đơn Hỏa tốc bị cập nhật trạng thái 'Trả hàng không thành công' vào ngày 01/06. Theo Slide 137, chậm nhất đến khoảng ngày nào Người bán phải liên hệ ĐVVC để lên lịch nhận lại trước khi kiện hàng bị tiêu hủy?",
      "options": [
        {
          "id": "opt1",
          "text": "Trong vòng 60 ngày"
        },
        {
          "id": "opt2",
          "text": "Trong vòng 21 ngày (đến khoảng ngày 22/06)"
        },
        {
          "id": "opt3",
          "text": "Trong vòng 3 ngày"
        },
        {
          "id": "opt4",
          "text": "Trong vòng 30 ngày"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 137 quy định thời hạn liên hệ ĐVVC nhận hàng hoàn là 30 ngày với đơn thường, nhưng riêng đơn Hỏa tốc chỉ là 21 ngày.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_176",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Một shop nhận lại kiện hàng hoàn vào ngày 10/08 và phát hiện sản phẩm bên trong bị vỡ nát do vận chuyển. Theo Slide 137, thời hạn tối đa để shop bấm nút Khiếu nại lên Shopee là khi nào và bằng chứng quan trọng nhất cần đính kèm là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Trong vòng 15 ngày; gửi thư tay về trụ sở Shopee"
        },
        {
          "id": "opt2",
          "text": "Trong vòng 3 ngày kể từ ngày cập nhật trạng thái; đính kèm ảnh/video trước & sau đóng gói và video mở kiểm hàng hoàn"
        },
        {
          "id": "opt3",
          "text": "Trong vòng 7 ngày; chỉ cần nhắn tin văn bản"
        },
        {
          "id": "opt4",
          "text": "Trong vòng 30 ngày; không cần bất kỳ hình ảnh hay video nào"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Thời hạn khiếu nại đơn giao không thành công bị bể vỡ/thiếu mất hàng là 3 ngày (sai trạng thái là 7 ngày), và video đóng gói/khui hàng là bằng chứng quyết định.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_177",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong Slide 139, lợi ích cốt lõi nhất mà dịch vụ FBS (Fulfillment by Shopee) mang lại cho đội ngũ quản trị của một doanh nghiệp bán hàng trên Shopee là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Shopee đảm nhiệm trọn gói lưu kho, nhận đơn, đóng gói, vận chuyển và CSKH giúp Người bán tập trung hoàn toàn vào bán hàng & tiếp thị để tăng doanh số"
        },
        {
          "id": "opt2",
          "text": "Người bán không cần nhập hàng hay tìm nguồn cung"
        },
        {
          "id": "opt3",
          "text": "Người bán được phép bán hàng giả không bị kiểm duyệt"
        },
        {
          "id": "opt4",
          "text": "Người bán không cần nộp thuế doanh nghiệp"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "FBS giải phóng nguồn lực vận hành kho bãi/đóng gói/giao hàng cho người bán để tập trung vào sản phẩm và marketing.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_178",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong Slide 151 về 'Tăng Tỷ lệ chuyển đổi (CR)', biện pháp 'Đóng gói các sản phẩm với nhiều mức chi phí khác nhau' giúp tăng chuyển đổi nhờ cơ chế nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Tăng tỷ lệ hoàn hàng"
        },
        {
          "id": "opt2",
          "text": "Phù hợp với nhiều khả năng thanh toán khác nhau của khách hàng (từ gói dùng thử giá nhỏ đến gói tiết kiệm cỡ lớn)"
        },
        {
          "id": "opt3",
          "text": "Làm khách hàng bối rối và thoát trang nhanh hơn"
        },
        {
          "id": "opt4",
          "text": "Chỉ phục vụ nhóm khách hàng giàu nhất"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Chia nhiều quy cách/mức giá (size nhỏ dùng thử, size tiêu chuẩn, combo tiết kiệm) giúp hạ rào cản chi trả cho khách mới và tối ưu giá trị cho khách mua quen.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_179",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong Slide 152 về 'Tăng số tiền mua trung bình (AOV)', những chương trình khuyến mãi nào được đề xuất trực tiếp để kéo khách mua nhiều sản phẩm hơn trong một đơn?",
      "options": [
        {
          "id": "opt1",
          "text": "Giảm giá 50% khi khách chỉ mua đúng 1 sản phẩm giá 5.000đ"
        },
        {
          "id": "opt2",
          "text": "Tắt toàn bộ công cụ Combo Khuyến Mãi và Mua Kèm Deal Sốc"
        },
        {
          "id": "opt3",
          "text": "Đóng gói theo combo, khuyến mãi mua 1 tặng 1 / mua 4 thanh toán 3, mức giá rẻ hơn khi mua số lượng lớn, tặng quà/thẻ tích điểm khi mua đạt mốc số lượng, mời mua thêm sản phẩm hỗ trợ"
        },
        {
          "id": "opt4",
          "text": "Giới hạn mỗi khách chỉ được mua tối đa 1 sản phẩm trong tháng"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 152 tổng hợp 14 kỹ thuật tăng AOV xoay quanh bán theo gói (bundling), chiết khấu theo số lượng, bán chéo (cross-sell) và bán thêm giá trị cao (up-sell).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_180",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong Slide 153 về 'Tăng lần quay lại mua hàng', hành động nào sau đây giúp duy trì kết nối cảm xúc và sự trung thành của khách hàng cũ một cách bền vững?",
      "options": [
        {
          "id": "opt1",
          "text": "Gửi 50 tin nhắn spam giống hệt nhau mỗi ngày cho khách cũ"
        },
        {
          "id": "opt2",
          "text": "Ngừng hỗ trợ bảo hành ngay sau khi khách đánh giá 5 sao"
        },
        {
          "id": "opt3",
          "text": "Thu thập và bán thông tin cá nhân của khách mà không xin phép"
        },
        {
          "id": "opt4",
          "text": "Tặng thẻ thành viên/tích điểm, chăm sóc qua ưu đãi follower & tin nhắn quảng bá, chúc mừng dịp đặc biệt (sinh nhật), báo sớm khuyến mãi và thường xuyên ra mắt phiên bản cải tiến"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 153 nhấn mạnh chiến lược giữ chân khách hàng dựa trên giá trị gia tăng, chăm sóc cá nhân hóa đúng dịp và tuân thủ pháp luật bảo vệ dữ liệu cá nhân.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_181",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Một shop thời trang bán trên Shopee muốn mở rộng sang TikTok Shop. Theo Slide 155–158, thay đổi lớn nhất về năng lực vận hành Marketing mà shop cần đầu tư thêm khi bước sang TikTok Shop là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ cần copy nguyên tiêu đề sản phẩm từ Shopee sang rồi ngồi chờ khách tìm kiếm"
        },
        {
          "id": "opt2",
          "text": "Năng lực sản xuất video ngắn đều đặn, vận hành phiên LIVE thường xuyên và quản lý mạng lưới KOC/Creator tiếp thị liên kết"
        },
        {
          "id": "opt3",
          "text": "Không cần đóng gói hàng vì TikTok Shop không giao hàng vật lý"
        },
        {
          "id": "opt4",
          "text": "Tăng phí xử lý đơn lên 50.000đ/đơn"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Khác với Shopee (Search-based), TikTok Shop là Discovery-based nên đòi hỏi đầu tư mạnh vào nội dung Video ngắn, LIVE và hệ sinh thái KOC.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_182",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Slide 158, trên TikTok Shop năm 2026, khoản phí nào do chính Người bán tự quyết định mức tỷ lệ % thay vì do sàn ấn định cứng?",
      "options": [
        {
          "id": "opt1",
          "text": "Thuế khấu trừ 1,5% theo Nghị định 117/2025"
        },
        {
          "id": "opt2",
          "text": "Phí giao dịch 6%"
        },
        {
          "id": "opt3",
          "text": "Hoa hồng tiếp thị liên kết (Affiliate cho KOC/Creator)"
        },
        {
          "id": "opt4",
          "text": "Phí xử lý đơn 3.000đ/đơn"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 158 nêu rõ: Hoa hồng tiếp thị liên kết do shop tự đặt (còn hoa hồng nền tảng, phí giao dịch 6%, phí xử lý 3.000đ và thuế 1,5% theo biểu quy định).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_183",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Một shop trên TikTok Shop bán sản phẩm giá 150.000đ (giá vốn 70.000đ, hoa hồng nền tảng 4%, phí giao dịch 6%, phí xử lý đơn 3.000đ, thuế 1,5%, bao bì 3.000đ). Nếu shop muốn lãi tối thiểu 20.000đ/đơn khi bán qua KOC, mức hoa hồng Affiliate tối đa shop có thể trả cho KOC là bao nhiêu %?",
      "options": [
        {
          "id": "opt1",
          "text": "5% (7.500đ/đơn)"
        },
        {
          "id": "opt2",
          "text": "50% (75.000đ/đơn)"
        },
        {
          "id": "opt3",
          "text": "Khoảng 24,5% (tương đương 36.750đ/đơn)"
        },
        {
          "id": "opt4",
          "text": "40% (60.000đ/đơn)"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Phí sàn & thuế = (4%+6%+1,5%)×150.000 + 3.000 = 17.250 + 3.000 = 20.250đ. Tổng chi phí ngoài affiliate = 70.000 + 20.250 + 3.000 = 93.250đ. Lãi trước affiliate = 150.000 - 93.250 = 56.750đ. Giữ lại 20.000đ ⇒ còn tối đa 36.750đ / 150.000đ = 24,5%.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_184",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong Slide 116–122, bốn công cụ thúc đẩy tương tác và chuyển đổi được trình bày liên tiếp trong nhóm 'Công Cụ Marketing' trên Shopee gồm những công cụ nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Phiếu gửi hàng, Phiếu xuất kho, Hóa đơn đỏ và Tờ khai hải quan"
        },
        {
          "id": "opt2",
          "text": "Xu thưởng Đánh giá, Xu của Shop, Giải thưởng của Shop (Vòng quay may mắn) và Top Sản phẩm nổi bật"
        },
        {
          "id": "opt3",
          "text": "Tài khoản phụ, Chế độ tạm nghỉ, Ví Shopee và Kho FBS"
        },
        {
          "id": "opt4",
          "text": "Chỉ có duy nhất Quảng cáo tìm kiếm"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 116–122 giới thiệu bộ 4 công cụ tương tác – kích cầu: Xu thưởng Đánh giá, Xu của Shop, Giải thưởng của Shop và Top Sản phẩm nổi bật.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_185",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Tại sao trong Slide 15 (Chọn kênh vận chuyển), yếu tố 'Trọng lượng quy đổi' lại cần được người bán đặc biệt lưu ý khi khai báo thông số sản phẩm trên Shopee?",
      "options": [
        {
          "id": "opt1",
          "text": "Vì trọng lượng quy đổi chỉ áp dụng cho sản phẩm số"
        },
        {
          "id": "opt2",
          "text": "Vì Shopee luôn tính phí vận chuyển bằng 0 cho hàng cồng kềnh"
        },
        {
          "id": "opt3",
          "text": "Vì với hàng nhẹ nhưng cồng kềnh (gấu bông, gối, hộp lớn), đơn vị vận chuyển tính cước theo trọng lượng quy đổi từ kích thước (D×R×C); nếu khai sai có thể bị truy thu phí ship chênh lệch hoặc từ chối lấy hàng"
        },
        {
          "id": "opt4",
          "text": "Vì trọng lượng quy đổi giúp tính thuế thu nhập cá nhân"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Trong logistics TMĐT, cước phí tính theo mức lớn hơn giữa cân nặng thực tế và trọng lượng quy đổi thể tích; khai báo chuẩn giúp tránh lệch phí ship và sự cố bàn giao ĐVVC.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_186",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong Slide 143 & 148, tính năng 'Tạo Hỏi – Đáp (FAQ) cho Shop' trong mục Quản lý Chat mang lại lợi ích gì cho cả Người mua lẫn Người bán?",
      "options": [
        {
          "id": "opt1",
          "text": "Tự động tạo mã giảm giá 90% cho mọi khách hỏi"
        },
        {
          "id": "opt2",
          "text": "Ngăn không cho Người mua nhắn tin gặp trực tiếp nhân viên tư vấn"
        },
        {
          "id": "opt3",
          "text": "Người mua nhận được câu trả lời tức thì 24/7 cho các câu hỏi thường gặp; Người bán giảm tải khối lượng chat lặp lại và cải thiện trải nghiệm phản hồi nhanh"
        },
        {
          "id": "opt4",
          "text": "Chỉ hiển thị khi shop bật Chế độ Tạm nghỉ"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Hỏi – Đáp (FAQ) giải đáp ngay các câu hỏi lặp lại (size, ship, bảo hành...) 24/7 trước khi khách cần chat trực tiếp với nhân viên.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_187",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Kênh học tập trực tuyến chính thức miễn phí của Shopee được giảng viên dẫn nguồn nhiều lần trong bài giảng Buổi 3 và Buổi 4 & 5 có tên là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Shopee Uni (banhang.shopee.vn/edu và kênh YouTube Shopee Uni Vietnam)"
        },
        {
          "id": "opt2",
          "text": "Shopee Bank"
        },
        {
          "id": "opt3",
          "text": "Shopee News TV"
        },
        {
          "id": "opt4",
          "text": "Shopee Logistics Academy Offline"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Shopee Uni (banhang.shopee.vn/edu) là học viện chính thức của Shopee cung cấp tài liệu, biểu phí, chính sách và khóa học cập nhật cho người bán.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_188",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong Slide 151 về 'Tăng Tỷ lệ chuyển đổi', việc 'Giới thiệu sản phẩm/dịch vụ thuyết phục để khách tin tưởng mình là chuyên gia trong ngành nghề đó' có tác dụng gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Giúp không cần cung cấp chính sách bảo hành"
        },
        {
          "id": "opt2",
          "text": "Tăng niềm tin mua sắm (Authority & Trust), giúp khách hàng yên tâm chốt đơn hơn so với các shop bán hàng chung chung thiếu am hiểu"
        },
        {
          "id": "opt3",
          "text": "Chỉ áp dụng cho ngành hàng ăn vặt"
        },
        {
          "id": "opt4",
          "text": "Giúp giảm phí hạ tầng 3.000đ/đơn xuống 0đ"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Xây dựng hình ảnh chuyên gia am hiểu sản phẩm (tư vấn đúng vấn đề, hướng dẫn chi tiết) củng cố niềm tin và trực tiếp nâng cao CR.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_189",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Một shop mới lập có 2 sản phẩm và 3 đánh giá đơn hàng muốn chạy 'Quảng cáo Tìm Kiếm Shop' nhưng không thấy nút mở tính năng này. Dựa vào Slide 105, nguyên nhân là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Shop chưa có kho hàng tại Bắc Ninh"
        },
        {
          "id": "opt2",
          "text": "Shop chưa đạt điều kiện tối thiểu của Quảng cáo Tìm Kiếm Shop (cần tối thiểu 10 đánh giá đơn hàng và 4 sản phẩm đang hoạt động)"
        },
        {
          "id": "opt3",
          "text": "Shop chưa đăng ký tài khoản phụ"
        },
        {
          "id": "opt4",
          "text": "Shopee đã xóa bỏ tính năng Quảng cáo Shop"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 105 nêu rõ điều kiện mở Quảng cáo Tìm Kiếm Shop là tối thiểu 10 đánh giá đơn hàng và 4 danh sách sản phẩm đang hoạt động.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_190",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Một shop có 4 điểm Sao Quả Tạ muốn đăng ký tham gia 'Chương trình Flash Sale lớn của Shopee' nhưng hệ thống từ chối. Theo Slide 85, nguyên nhân chính là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Shop chưa bật chế độ tạm nghỉ"
        },
        {
          "id": "opt2",
          "text": "Shop chưa tham gia gói Voucher Xtra"
        },
        {
          "id": "opt3",
          "text": "Shop có từ 3 điểm Sao Quả Tạ trở lên sẽ không thể đăng ký các Chương trình Khuyến mãi cùng Shopee"
        },
        {
          "id": "opt4",
          "text": "Shop chỉ được đăng ký khi có từ 6 điểm Sao Quả Tạ trở lên"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 85 quy định rõ: Shop có ≥ 3 điểm Sao Quả Tạ sẽ bị chặn đăng ký tham gia Chương trình của Shopee.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_191",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Theo Slide 85, ngoài điểm Sao Quả Tạ và thời hạn đăng ký, bốn tiêu chí vận hành và chất lượng gian hàng nào thường được Shopee xét duyệt khi đăng ký Chương trình của Shopee?",
      "options": [
        {
          "id": "opt1",
          "text": "Nhóm Người bán (trong nước/nước ngoài), Thời gian chuẩn bị hàng trung bình, Đánh giá Shop và Tỷ lệ hàng đặt trước"
        },
        {
          "id": "opt2",
          "text": "Số lượng tài khoản ngân hàng, diện tích văn phòng, số nhân viên và màu đồng phục"
        },
        {
          "id": "opt3",
          "text": "Chỉ xét duy nhất doanh số ngày hôm qua"
        },
        {
          "id": "opt4",
          "text": "Số video trên YouTube, số bài viết blog và số lượt gọi điện"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 85 liệt kê 4 điều kiện thiết lập theo từng chương trình: Nhóm Người Bán, Thời gian Chuẩn bị hàng trung bình, Đánh Giá Shop và Tỉ Lệ Hàng Đặt Trước.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_192",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Theo Slide 66, tên sản phẩm 'Đầm đỏ nữ Zara' minh họa cho công thức đặt tên chuẩn của ngành hàng Thời trang là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Loại + Thương hiệu + (Giới tính) + (Màu sắc)"
        },
        {
          "id": "opt2",
          "text": "Loại + Số lượng cái + Hạn sử dụng"
        },
        {
          "id": "opt3",
          "text": "Loại + Thương hiệu + Dung lượng RAM + Bộ nhớ"
        },
        {
          "id": "opt4",
          "text": "Thương hiệu + Mức giảm giá %"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 66 quy định cấu trúc tên ngành Thời trang: Loại + Thương hiệu + (Giới tính) + (Màu sắc).",
      "points": 1
    },
    {
      "id": "q_emarc_b45_193",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong Slide 131 về Phiếu giao hàng, tại sao cần lưu ý 'Mã vạch nên được in rõ ràng, tránh bị phai mực hoặc mờ vạch'?",
      "options": [
        {
          "id": "opt1",
          "text": "Để người mua tự đọc mã vạch bằng mắt thường"
        },
        {
          "id": "opt2",
          "text": "Để đơn vị vận chuyển và các trạm trung chuyển quét mã vạch tự động nhanh chóng, tránh thất lạc kiện hàng hoặc giao trễ đơn"
        },
        {
          "id": "opt3",
          "text": "Vì mã vạch mờ sẽ làm đổi màu sản phẩm bên trong"
        },
        {
          "id": "opt4",
          "text": "Để giảm giá trị thuế khấu trừ trên đơn"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Hệ thống phân loại tự động của các hãng vận chuyển TMĐT phụ thuộc vào quét mã vạch/mã vận đơn; in mờ gây lỗi quét, chậm tiến độ hoặc thất lạc.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_194",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Trong quy trình 'Marketing Liên kết (Affiliate)' trên cả Shopee (Slide 107) và TikTok Shop (Slide 157), ưu điểm lớn nhất của mô hình trả phí theo hoa hồng đối với shop nhỏ là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Được sàn miễn toàn bộ phí giao dịch 6%"
        },
        {
          "id": "opt2",
          "text": "Tự động tăng điểm đánh giá lên 5 sao"
        },
        {
          "id": "opt3",
          "text": "Không bao giờ phải gửi sản phẩm thật cho khách hàng"
        },
        {
          "id": "opt4",
          "text": "Chỉ phải trả hoa hồng khi có giao dịch thành công và hợp lệ, giúp kiểm soát chặt tỷ lệ chi phí marketing trên doanh thu (CiR) và giảm rủi ro đốt tiền quảng cáo không ra đơn"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Affiliate là mô hình Performance thuần túy (chỉ trả hoa hồng trên đơn thành công hợp lệ), giúp shop nhỏ kiểm soát rủi ro dòng tiền và biên lợi nhuận tốt hơn.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_195",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Một shop bán thực phẩm khô đóng gói muốn giảm tỷ lệ giao hàng trễ (LSR) trong các đợt Mega Sale 11.11. Biện pháp nào sau đây hiệu quả và đúng tinh thần vận hành Buổi 4 & 5?",
      "options": [
        {
          "id": "opt1",
          "text": "Nhắn tin yêu cầu khách tự bấm hủy đơn khi thấy quá tải"
        },
        {
          "id": "opt2",
          "text": "Tắt toàn bộ tin nhắn và đợi hết tuần mới xác nhận đơn"
        },
        {
          "id": "opt3",
          "text": "Chuẩn bị sẵn bao bì/vật tư, kiểm soát tồn kho chính xác trước sale, in kèm phiếu đóng gói/xuất hàng, phân quyền tài khoản phụ cho nhân sự xử lý đơn và bàn giao sớm cho ĐVVC"
        },
        {
          "id": "opt4",
          "text": "Giao kiện hàng rỗng trước rồi gửi hàng thật sau"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Chuẩn bị tồn kho, bao bì, phiếu đóng gói và phân quyền nhân sự qua Sub-account giúp tăng tốc xử lý đơn; yêu cầu khách hủy đơn hay giao kiện rỗng đều bị phạt nặng Sao Quả Tạ/khóa tài khoản.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_196",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Theo Slide 152, việc 'Tập trung tốt hơn vào những khách hàng có khả năng chi trả nhiều' gắn với quy luật nào trong quản trị kinh doanh?",
      "options": [
        {
          "id": "opt1",
          "text": "Quy luật cung cầu tiền tệ"
        },
        {
          "id": "opt2",
          "text": "Quy luật 20/80 (20% khách hàng sẽ mang lại 80% doanh số)"
        },
        {
          "id": "opt3",
          "text": "Quy luật 1/99"
        },
        {
          "id": "opt4",
          "text": "Quy luật 50/50"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 152 nhắc rõ nguyên lý Pareto 20/80: 20% nhóm khách hàng giá trị cao có thể mang lại tới 80% doanh số.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_197",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO3",
      "content": "Trong Slide 111 về Vận hành phiên Live, 6 đầu việc chuẩn bị 'TRƯỚC LIVE' bao gồm những nội dung nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Chọn sản phẩm, kịch bản theo khung giờ, ưu đãi riêng cho live, kiểm tra tồn kho, thiết bị & ánh sáng, và báo trước lịch live"
        },
        {
          "id": "opt2",
          "text": "Chỉ cần mở điện thoại lên bấm phát trực tiếp ngay"
        },
        {
          "id": "opt3",
          "text": "Đăng ký mã số thuế và mua xe tải"
        },
        {
          "id": "opt4",
          "text": "Cắt clip đăng lại, xem số liệu, đóng gói đơn hàng"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 111 liệt kê đủ 6 đầu việc TRƯỚC LIVE giúp phiên livestream mượt mà, thu hút và sẵn sàng năng lực kho vận.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_198",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Tại sao trong Slide 114, Luật TMĐT 2025 lại quy định trách nhiệm tách bạch và chặt chẽ cho cả 3 chủ thể (Người bán – Người livestream – Người tiếp thị liên kết) cùng quyền dừng live của Sàn?",
      "options": [
        {
          "id": "opt1",
          "text": "Nhằm minh bạch nguồn gốc, chống hàng giả/quảng cáo sai sự thật, bảo vệ quyền lợi người tiêu dùng và quy rõ trách nhiệm pháp lý khi phát sinh vi phạm trong thương mại qua livestream"
        },
        {
          "id": "opt2",
          "text": "Nhằm tăng giá bán sản phẩm lên gấp đôi"
        },
        {
          "id": "opt3",
          "text": "Nhằm loại bỏ vai trò của các đơn vị vận chuyển"
        },
        {
          "id": "opt4",
          "text": "Nhằm cấm hoàn toàn mọi hoạt động bán hàng trên mạng xã hội"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Khung pháp lý Luật TMĐT 2025 (hiệu lực 01/7/2026) khắc phục khoảng trống pháp lý trước đây trong livestream bán hàng và affiliate, bảo vệ người tiêu dùng và môi trường cạnh tranh lành mạnh.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_199",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO3",
      "content": "Một shop có 100 đơn hàng từ một phiên livestream nhưng có tới 25 đơn bị khách hủy/hoàn. Dựa vào Slide 112 (Chỉ số đo hiệu quả live), chỉ số nào phản ánh trực tiếp vấn đề này và thuộc nhóm nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Tỷ lệ nhấp sản phẩm, thuộc nhóm Bán hàng"
        },
        {
          "id": "opt2",
          "text": "Tỷ lệ hủy/hoàn của đơn từ live = 25%, thuộc nhóm chỉ số Logistics"
        },
        {
          "id": "opt3",
          "text": "Lượt thả tim, thuộc nhóm Tương tác"
        },
        {
          "id": "opt4",
          "text": "Số người xem cùng lúc cao nhất, thuộc nhóm Thu hút"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 112 bổ sung riêng nhóm chỉ số Logistics: 'Tỷ lệ hủy/hoàn của đơn từ live' để đánh giá chất lượng đơn hàng thực tế thay vì chỉ nhìn tổng đơn chốt trên live.",
      "points": 1
    },
    {
      "id": "q_emarc_b45_200",
      "chapterCategory": "Buổi 4 & 5: Các công cụ E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO3",
      "content": "Tổng kết nội dung Buổi 4 & 5 (Slide 161), ba trụ cột chính mà sinh viên cần làm chủ khi thực hành vận hành gian hàng trên sàn TMĐT là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ chạy quảng cáo ngoài sàn mà bỏ qua tối ưu nội sàn"
        },
        {
          "id": "opt2",
          "text": "Tạo & chuẩn hóa gian hàng chuẩn SEO; sử dụng thành thạo các công cụ E-Marcomme trên sàn (khuyến mãi, ads, live, affiliate, so sánh Shopee – TikTok Shop); và quản lý vòng đời đơn hàng & CSKH"
        },
        {
          "id": "opt3",
          "text": "Chỉ cần tạo tài khoản rồi để đó không cần đăng sản phẩm"
        },
        {
          "id": "opt4",
          "text": "Chỉ học lý thuyết kinh tế vĩ mô không cần thực hành Kênh Người Bán"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 161 tóm tắt 3 khối năng lực thực hành của Buổi 4 & 5: Tạo gian hàng chuẩn SEO, Các công cụ E-Marcomme trên sàn, và Quản lý đơn hàng/vận hành/CSKH.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_001",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO4",
      "content": "Theo Slide 8 Buổi 8, quy trình lập Kế hoạch E-Marcomme chuẩn gồm bao nhiêu bước và đi theo thứ tự nào ở 4 bước đầu tiên?",
      "options": [
        {
          "id": "opt1",
          "text": "10 bước; bắt đầu từ Đánh giá kết quả cuối năm"
        },
        {
          "id": "opt2",
          "text": "8 bước; 4 bước đầu là: (1) Nghiên cứu thị trường → (2) Phân tích khách hàng → (3) Xác định mục tiêu kinh doanh → (4) Đánh giá tình hình kinh doanh hiện tại của Shop"
        },
        {
          "id": "opt3",
          "text": "4 bước; bắt đầu từ Tính toán ngân sách → Lên kế hoạch thực hiện"
        },
        {
          "id": "opt4",
          "text": "8 bước; 4 bước đầu là: Chạy quảng cáo → Đóng gói → Lập ngân sách → Nghiên cứu thị trường"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 8 trình bày đủ 8 bước: 1. Nghiên cứu thị trường, 2. Phân tích khách hàng, 3. Xác định mục tiêu kinh doanh, 4. Đánh giá tình hình kinh doanh hiện tại của Shop, 5. Thực hiện E-Marcomme Mix, 6. Tính toán ngân sách và nguồn lực, 7. Lên kế hoạch thực hiện, 8. Theo dõi hiệu quả & tối ưu.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_002",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO4",
      "content": "Trong 8 bước lập kế hoạch E-Marcomme (Slide 8), 4 bước cuối cùng (Bước 5 đến Bước 8) theo đúng thứ tự là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "(5) Nghiên cứu thị trường → (6) Phân tích khách hàng → (7) Xác định mục tiêu → (8) Đóng cửa shop"
        },
        {
          "id": "opt2",
          "text": "(5) Theo dõi hiệu quả → (6) Lên kế hoạch thực hiện → (7) Tính ngân sách → (8) E-Marcomme Mix"
        },
        {
          "id": "opt3",
          "text": "(5) Thực hiện E-Marcomme Mix → (6) Tính toán ngân sách & nguồn lực hợp lý → (7) Lên kế hoạch thực hiện → (8) Theo dõi hiệu quả & tối ưu, điều chỉnh kế hoạch"
        },
        {
          "id": "opt4",
          "text": "(5) Đăng ký CCCD → (6) Đặt tên shop → (7) In phiếu gửi hàng → (8) Rút tiền"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Từ Bước 5 đến Bước 8 đi từ thiết kế giải pháp hỗn hợp (Mix) → dự toán ngân sách/nguồn lực → kế hoạch hành động (Action Plan) → đo lường và tối ưu.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_003",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO4",
      "content": "Theo Slide 9, Bước 1 (Nghiên cứu thị trường) trong kế hoạch E-Marcomme tập trung vào 3 nội dung chính nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Tạo mã giảm giá, mở livestream và cài đặt Trợ lý Chat"
        },
        {
          "id": "opt2",
          "text": "Lập bảng lương nhân sự và mua máy in mã vạch"
        },
        {
          "id": "opt3",
          "text": "Chỉ cần hỏi ý kiến của 1 người thân trong gia đình"
        },
        {
          "id": "opt4",
          "text": "Phân tích bối cảnh thị trường & ngành hàng; phân tích sản phẩm & thương hiệu của doanh nghiệp; xác định đối thủ cạnh tranh trực tiếp & lập bảng so sánh với đối thủ"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 9 nêu rõ 3 nhiệm vụ của Bước 1: bối cảnh ngành hàng, sản phẩm & thương hiệu nội tại, và lập bảng so sánh đối thủ cạnh tranh trực tiếp.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_004",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO4",
      "content": "Ở Bước 2 (Phân tích khách hàng, Slide 10–12), người lập kế hoạch E-Marcomme cần triển khai 3 công cụ phân tích cốt lõi nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Bảng Sao Quả Tạ, Phiếu gửi hàng và Bảng thuế GTGT"
        },
        {
          "id": "opt2",
          "text": "Chỉ cần đếm tổng số người dùng Internet tại Việt Nam"
        },
        {
          "id": "opt3",
          "text": "Phân khúc khách hàng (4 cơ sở: Địa lý, Nhân khẩu học, Tâm lý học, Hành vi), Xây dựng hành trình khách hàng (Customer Journey), và Chân dung khách hàng mục tiêu (Persona)"
        },
        {
          "id": "opt4",
          "text": "Chỉ cần lấy danh sách số điện thoại ngẫu nhiên"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Bước 2 nối liền 3 lớp phân tích: Phân khúc (Segmentation) → Chân dung (Persona) → Hành trình khách hàng (Customer Journey).",
      "points": 1
    },
    {
      "id": "q_emarc_b8_005",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO4",
      "content": "Trong Bước 3 (Xác định mục tiêu theo nguyên tắc SMART, Slide 14), năm chữ cái S – M – A – R – T đại diện cho những tiêu chí nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Shopee – Mall – Affiliate – Review – TikTok"
        },
        {
          "id": "opt2",
          "text": "Simple – Marketing – Ads – Revenue – Traffic"
        },
        {
          "id": "opt3",
          "text": "Sales – Margin – AOV – ROAS – Tax"
        },
        {
          "id": "opt4",
          "text": "Specific (Cụ thể) – Measurable (Đo lường được) – Achievable (Khả thi) – Relevant (Liên quan/Phù hợp) – Time-bound (Có thời hạn)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Nguyên tắc SMART gồm: Specific (Cụ thể), Measurable (Đo lường được), Achievable (Khả thi), Relevant (Phù hợp), Time-bound (Có khung thời gian rõ ràng).",
      "points": 1
    },
    {
      "id": "q_emarc_b8_006",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO4",
      "content": "Trong ví dụ mục tiêu SMART cho shop bánh tráng trộn trên Slide 14: 'Tăng doanh số shop bánh tráng trộn trên Shopee từ 5 triệu lên 8 triệu đồng/tháng trong 3 tháng tới, nhờ mã giảm giá và 2 buổi livestream/tuần', yếu tố 'M (Measurable)' thể hiện ở cụm thông tin nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Tăng doanh số shop bánh tráng trộn"
        },
        {
          "id": "opt2",
          "text": "Từ 5 triệu lên 8 triệu đồng/tháng (con số cụ thể có thể đo lường được)"
        },
        {
          "id": "opt3",
          "text": "Phù hợp tệp sinh viên"
        },
        {
          "id": "opt4",
          "text": "Trong 3 tháng tới"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 14 phân tích rõ: S = doanh số trên Shopee; M = 5 → 8 triệu/tháng; A = bằng mã giảm giá + livestream; R = phù hợp tệp sinh viên; T = trong 3 tháng.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_007",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO4",
      "content": "Mục tiêu nào sau đây ĐẠT chuẩn SMART (có kèm góc độ vận hành Logistics như khuyến nghị ở Slide 14)?",
      "options": [
        {
          "id": "opt1",
          "text": "Tăng doanh số gian hàng phụ kiện trên Shopee từ 10 triệu lên 18 triệu đồng/tháng trong 6 tháng tới bằng quảng cáo tìm kiếm và 3 phiên live/tuần, đồng thời duy trì tỷ lệ đơn giao thành công ≥ 95%"
        },
        {
          "id": "opt2",
          "text": "Trở thành shop lớn nhất Việt Nam ngay ngày mai với ngân sách 0 đồng"
        },
        {
          "id": "opt3",
          "text": "Tăng lượt tương tác fanpage cho vui"
        },
        {
          "id": "opt4",
          "text": "Bán được thật nhiều hàng nhất có thể trong tương lai"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Đáp án đúng hội tụ đủ 5 tiêu chí SMART và bổ sung KPI vận hành 'tỷ lệ đơn giao thành công ≥ 95%' theo góc nhìn Logistics trên Slide 14.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_008",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO4",
      "content": "Trong Bước 4 (Đánh giá tình hình kinh doanh hiện tại của Shop trên Kênh Người Bán Shopee, Slide 15), công cụ Phân tích bán hàng chia thành 6 mục chính nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Tổng quan, Sản phẩm, Bán hàng & Dịch vụ, Truy cập, Marketing, và Quân Sư Bán Hàng"
        },
        {
          "id": "opt2",
          "text": "Thuế GTGT, Thuế TNCN, Phí cố định, Phí hạ tầng, Phí rút tiền và Bảo hiểm"
        },
        {
          "id": "opt3",
          "text": "Chỉ có 2 mục là Doanh thu và Chi phí"
        },
        {
          "id": "opt4",
          "text": "Trang chủ, Giỏ hàng, Tin nhắn, Cài đặt, Đóng gói và Rút tiền"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 15 liệt kê đủ 6 mục của Phân tích bán hàng Shopee: 1. Tổng quan, 2. Sản phẩm, 3. Bán hàng & Dịch vụ, 4. Truy cập, 5. Marketing, 6. Quân Sư Bán Hàng.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_009",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO4",
      "content": "Trong 6 mục Phân tích bán hàng Shopee (Slide 15), mục nào 'cung cấp các đề xuất chi tiết dành riêng cho sản phẩm đăng bán của Shop' và mục nào đánh giá 'tỷ lệ truy cập có Chat, tỷ lệ phản hồi và tỷ lệ chuyển đổi'?",
      "options": [
        {
          "id": "opt1",
          "text": "Quân Sư Bán Hàng cung cấp đề xuất chi tiết cho sản phẩm; Bán hàng & Dịch vụ đánh giá hiệu suất dịch vụ khách hàng (tỷ lệ truy cập có Chat, tỷ lệ phản hồi, CR)"
        },
        {
          "id": "opt2",
          "text": "Marketing cung cấp đề xuất đóng gói; Sản phẩm đánh giá Chat"
        },
        {
          "id": "opt3",
          "text": "Không có mục nào cung cấp các thông tin trên"
        },
        {
          "id": "opt4",
          "text": "Truy cập cung cấp đề xuất sản phẩm; Tổng quan đánh giá Chat"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 15 mô tả rõ chức năng từng mục: mục 3 (Bán hàng & Dịch vụ) đo lường tỷ lệ truy cập có Chat, tỷ lệ phản hồi & CR; mục 6 (Quân Sư Bán Hàng) đưa ra đề xuất tối ưu riêng cho từng sản phẩm.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_010",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO4",
      "content": "Theo Slide 16, trang 'Hiệu quả hoạt động' trên Kênh Người Bán Shopee cung cấp thông tin tổng quan về 4 nhóm chỉ số nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Các sản phẩm vi phạm, Quản lý đơn hàng, Chăm sóc khách hàng, và Mức độ hài lòng của Người mua"
        },
        {
          "id": "opt2",
          "text": "Lượt thích Facebook, Lượt xem YouTube, Tỷ lệ mở Email, và Thứ hạng Google"
        },
        {
          "id": "opt3",
          "text": "Chỉ hiển thị duy nhất tổng doanh thu năm"
        },
        {
          "id": "opt4",
          "text": "Chi phí thuê nhà, Lương nhân viên, Tiền điện và Tiền nước"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 16 nêu 4 nhóm chỉ số cốt lõi trên trang Hiệu quả hoạt động: Sản phẩm vi phạm, Quản lý đơn hàng, Chăm sóc khách hàng, và Mức độ hài lòng của Người mua.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_011",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO4",
      "content": "Khi đánh giá hiệu suất công cụ 'Mã giảm giá của Shop' trên Shopee (Slide 17), chỉ số 'Tỷ lệ sử dụng' được tính bằng công thức nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Tổng chi phí mã giảm giá / Tổng doanh thu"
        },
        {
          "id": "opt2",
          "text": "Tổng số lượt xem shop / Tổng số mã phát hành"
        },
        {
          "id": "opt3",
          "text": "Tổng số mã sử dụng trong các đơn hàng đã xác nhận / Tổng số lượt nhận mã (trong khoảng thời gian đã chọn)"
        },
        {
          "id": "opt4",
          "text": "Tổng số người theo dõi shop / Tổng số đơn hàng"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 17 định nghĩa rõ 6 chỉ số Mã giảm giá: Doanh số, Nhận, Đơn hàng, Tỷ lệ sử dụng (= số mã dùng trong đơn xác nhận / tổng lượt nhận), Người mua duy nhất, và Chi phí.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_012",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO4",
      "content": "Trong tháng 10, Shop T phát hành một Mã giảm giá và có 500 lượt khách bấm 'Nhận' mã, trong đó có 125 mã được áp dụng vào các đơn hàng đã xác nhận. 'Tỷ lệ sử dụng' của mã giảm giá này là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "40%"
        },
        {
          "id": "opt2",
          "text": "25%"
        },
        {
          "id": "opt3",
          "text": "12,5%"
        },
        {
          "id": "opt4",
          "text": "50%"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Tỷ lệ sử dụng = 125 / 500 = 0,25 = 25%.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_013",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO4",
      "content": "Theo Slide 17, chỉ số 'Người mua' trong báo cáo hiệu suất Mã giảm giá của Shop trên Shopee đo lường đối tượng nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Tổng số nhân viên vận hành của Shop"
        },
        {
          "id": "opt2",
          "text": "Tổng số lượt xem trang chủ của Shop"
        },
        {
          "id": "opt3",
          "text": "Tổng số lượt khách bấm lưu mã nhưng chưa đặt hàng"
        },
        {
          "id": "opt4",
          "text": "Tổng số lượng Người mua DUY NHẤT đã sử dụng ít nhất một Mã giảm giá của Shop trên toàn bộ đơn hàng được xác nhận"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 17 định nghĩa 'Người mua' là tổng số Người mua duy nhất (unique buyers) đã dùng ít nhất 1 mã giảm giá của Shop trong các đơn đã xác nhận.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_014",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO4",
      "content": "Trong Bước 5 (E-Marcomme Mix, Slide 20), hoạt động marketing được chia làm hai nhóm lớn nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Marketing trong sàn TMĐT (11 công cụ từ Chương trình Shopee, Mã giảm giá, Combo, Deal sốc, Freeship, Xu, Follower, Affiliate, Top SP nổi bật, Quảng cáo...) và Marketing ngoài sàn TMĐT"
        },
        {
          "id": "opt2",
          "text": "Chỉ có Marketing truyền thống bằng báo giấy"
        },
        {
          "id": "opt3",
          "text": "Quản trị nhân sự và Kế toán thuế"
        },
        {
          "id": "opt4",
          "text": "Chỉ có Quảng cáo trả phí, không dùng công cụ khuyến mãi"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Bước 5 (E-Marcomme Mix) phối hợp đồng bộ các công cụ Marketing trong sàn TMĐT và các kênh kéo traffic ngoài sàn TMĐT.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_015",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO4",
      "content": "Theo Slide 21, Bước 6 (Dự toán Ngân sách) trong kế hoạch E-Marcomme gồm hai nội dung cốt lõi nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Dự báo về thu nhập (doanh thu dự kiến) và Đánh giá chi phí cho việc thực hiện kế hoạch"
        },
        {
          "id": "opt2",
          "text": "Chỉ ước lượng lợi nhuận mà bỏ qua mọi chi phí vận hành"
        },
        {
          "id": "opt3",
          "text": "Không cần lập dự toán vì doanh thu online tự tăng"
        },
        {
          "id": "opt4",
          "text": "Chỉ liệt kê chi phí quảng cáo mà không cần dự báo doanh thu"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 21 xác định 2 vế của Dự toán Ngân sách: Dự báo thu nhập và Đánh giá đầy đủ chi phí thực hiện kế hoạch.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_016",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO4",
      "content": "Theo Slide 22, một Kế hoạch thực hiện (Action Plan – Bước 7) chuẩn mực phải làm rõ 4 yếu tố nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ cần ghi ngày bắt đầu và không cần chỉ tiêu đo lường"
        },
        {
          "id": "opt2",
          "text": "Chỉ cần ghi danh sách công việc mà không cần người phụ trách hay hạn chót"
        },
        {
          "id": "opt3",
          "text": "Tên trường đại học, Số điện thoại cá nhân, Sở thích và Địa chỉ nhà"
        },
        {
          "id": "opt4",
          "text": "Những công việc chính; Ai phụ trách chính (PIC); Thời gian thực hiện như thế nào; và Chỉ tiêu đo lường hiệu quả (KPI)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 22 nêu 4 thành phần bắt buộc của Action Plan: Công việc chính, Người phụ trách chính (PIC - Person In Charge), Thời gian thực hiện và Chỉ tiêu đo lường hiệu quả.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_017",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO4",
      "content": "Trong bảng Kế hoạch thực hiện (Action Plan, Slide 22), thuật ngữ viết tắt 'PIC' có nghĩa là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Price In Cart (Giá trong giỏ hàng)"
        },
        {
          "id": "opt2",
          "text": "Person In Charge (Người phụ trách chính cho đầu việc đó)"
        },
        {
          "id": "opt3",
          "text": "Picture (Hình ảnh sản phẩm)"
        },
        {
          "id": "opt4",
          "text": "Paid Internet Click (Lượt nhấp trả phí)"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "PIC (Person In Charge) là người chịu trách nhiệm chính cho từng hạng mục công việc trong Action Plan.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_018",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO4",
      "content": "Trong bảng Đo lường KPI theo Năm và theo Tháng ở Bước 8 (Slide 24–25), ba cột theo dõi hiệu quả cho từng công cụ (Traffic ngoài sàn, Mã giảm giá, Chương trình của Shop, Combo, Quảng cáo Shopee) là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Tên đối thủ, Giá đối thủ, và Địa chỉ đối thủ"
        },
        {
          "id": "opt2",
          "text": "Result (Kết quả: Click hoặc Đơn hàng), Chi phí (VNĐ), và Cost/result (Chi phí trên mỗi kết quả)"
        },
        {
          "id": "opt3",
          "text": "Chỉ theo dõi duy nhất cột Chi phí"
        },
        {
          "id": "opt4",
          "text": "Số lượng nhân viên, Số giờ họp, và Số máy tính"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Bảng đo lường Slide 24–25 theo dõi từng kênh qua 3 cột: Result, Chi phí (VNĐ) và Cost/result để so sánh hiệu suất giữa Năm N và KPI Năm N+1 (hoặc giữa các tháng).",
      "points": 1
    },
    {
      "id": "q_emarc_b8_019",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO4",
      "content": "Trong bảng đo lường KPI tháng 1 (Slide 25), công cụ 'Quảng cáo Shopee' tốn chi phí 3.600.000đ và mang lại 120 đơn hàng; công cụ 'Mã giảm giá' tốn 2.000.000đ và mang lại 100 đơn hàng. Chỉ số Cost/result của hai công cụ này lần lượt là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "Quảng cáo Shopee: 20.000đ/đơn; Mã giảm giá: 30.000đ/đơn"
        },
        {
          "id": "opt2",
          "text": "Quảng cáo Shopee: 30.000đ/đơn; Mã giảm giá: 20.000đ/đơn"
        },
        {
          "id": "opt3",
          "text": "Quảng cáo Shopee: 3.000đ/đơn; Mã giảm giá: 2.000đ/đơn"
        },
        {
          "id": "opt4",
          "text": "Cả hai đều có Cost/result = 25.000đ/đơn"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Cost/result = Chi phí / Kết quả. Quảng cáo Shopee = 3.600.000 / 120 = 30.000đ/đơn; Mã giảm giá = 2.000.000 / 100 = 20.000đ/đơn.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_020",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO4",
      "content": "Trong bảng tổng hợp hiệu quả theo tháng (Slide 25), một shop đạt Doanh thu 50.000.000đ, tổng Chi phí 40.000.000đ (Lợi nhuận 10.000.000đ). Chỉ số ROI (Lợi nhuận / Chi phí) trong tháng đó là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "25%"
        },
        {
          "id": "opt2",
          "text": "80%"
        },
        {
          "id": "opt3",
          "text": "125%"
        },
        {
          "id": "opt4",
          "text": "20%"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "ROI = Lợi nhuận / Chi phí = 10.000.000 / 40.000.000 = 0,25 = 25%.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_021",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO4",
      "content": "Theo Slide 26–28, cấu trúc chuẩn của bản Kế hoạch E-Marcomme (Tiểu luận cuối kỳ) được chia thành bao nhiêu phần lớn và tên của các phần đó là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "1 phần duy nhất là bảng chi phí quảng cáo"
        },
        {
          "id": "opt2",
          "text": "5 phần chỉ xoay quanh lý thuyết kinh tế vĩ mô"
        },
        {
          "id": "opt3",
          "text": "2 phần: Phần 1 Giới thiệu bản thân; Phần 2 Kết luận"
        },
        {
          "id": "opt4",
          "text": "3 phần: Phần 1 Mở đầu – Khái quát ý tưởng kinh doanh; Phần 2 Nội dung – Sản phẩm của dự án; Phần 3 Tổ chức thực hiện"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 26–28 quy định cấu trúc 3 phần rõ ràng: Phần 1 Mở đầu, Phần 2 Nội dung – Sản phẩm, Phần 3 Tổ chức thực hiện.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_022",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO4",
      "content": "Trong Phần 3 (Tổ chức thực hiện, Slide 27), mô hình kinh doanh nào được yêu cầu áp dụng để phác thảo toàn diện dự án với 9 thành phần?",
      "options": [
        {
          "id": "opt1",
          "text": "Mô hình 5 áp lực cạnh tranh của Michael Porter"
        },
        {
          "id": "opt2",
          "text": "Ma trận BCG"
        },
        {
          "id": "opt3",
          "text": "Chuỗi giá trị công nghiệp nặng"
        },
        {
          "id": "opt4",
          "text": "Lean Canvas"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 27 yêu cầu mục 4 trong Phần 3 là Mô hình kinh doanh Lean Canvas gồm 9 thành phần (4.1 đến 4.9).",
      "points": 1
    },
    {
      "id": "q_emarc_b8_023",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO4",
      "content": "Trong 9 thành phần của mô hình Lean Canvas trình bày trên Slide 27, thành phần 'Unique Value Proposition (UVP)' và 'Unfair Advantage' lần lượt có nghĩa là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Cấu trúc chi phí và Nguồn thu nhập"
        },
        {
          "id": "opt2",
          "text": "Vấn đề khách hàng và Chỉ số chủ chốt"
        },
        {
          "id": "opt3",
          "text": "Đề xuất giá trị khác biệt và Lợi thế cạnh tranh độc quyền (khó sao chép)"
        },
        {
          "id": "opt4",
          "text": "Phân khúc khách hàng và Kênh bán hàng"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 27 liệt kê 9 ô Lean Canvas: 4.1 Problem, 4.2 Customer Segment, 4.3 Unique Value Proposition (Đề xuất giá trị khác biệt), 4.4 Solution, 4.5 Key Metrics, 4.6 Revenue streams, 4.7 Cost Structure, 4.8 Channels, 4.9 Unfair Advantage (Lợi thế cạnh tranh độc quyền).",
      "points": 1
    },
    {
      "id": "q_emarc_b8_024",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO4",
      "content": "Thành phần nào sau đây KHÔNG thuộc 9 ô của mô hình Lean Canvas được liệt kê trên Slide 27?",
      "options": [
        {
          "id": "opt1",
          "text": "Problem (Vấn đề) và Solution (Giải pháp)"
        },
        {
          "id": "opt2",
          "text": "Revenue streams (Nguồn thu nhập) và Cost Structure (Chi phí)"
        },
        {
          "id": "opt3",
          "text": "Lịch sử hình thành nền kinh tế toàn cầu"
        },
        {
          "id": "opt4",
          "text": "Key Metrics (Chỉ số chủ chốt) và Channels (Kênh bán hàng)"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Lean Canvas tập trung gọn nhẹ vào 9 yếu tố cốt lõi của mô hình kinh doanh khởi nghiệp/TMĐT, không bao gồm lịch sử kinh tế toàn cầu.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_025",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO4",
      "content": "Trong Phần 3 mục 7.4 (Slide 28), nội dung 'Kế hoạch vận hành & fulfillment' mang đậm dấu ấn ngành Logistics cần trình bày những hạng mục cụ thể nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Dự báo đơn hàng theo lịch campaign, tồn kho an toàn, đóng gói, lựa chọn đơn vị vận chuyển, và quy trình xử lý hoàn hàng"
        },
        {
          "id": "opt2",
          "text": "Chỉ cần vẽ logo và slogan của nhóm"
        },
        {
          "id": "opt3",
          "text": "Chỉ cần ghi tên 1 hãng vận chuyển bất kỳ"
        },
        {
          "id": "opt4",
          "text": "Không cần dự báo tồn kho vì có thể hủy đơn khi hết hàng"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Mục 7.4 (Slide 28) yêu cầu đầy đủ 5 khía cạnh vận hành logistics: dự báo đơn theo lịch campaign, tồn kho an toàn, đóng gói, đơn vị vận chuyển, và xử lý hoàn hàng.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_026",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO4",
      "content": "Theo Slide 29 (và Slide 12 Buổi 1), cơ cấu chấm điểm 100 điểm của Tiểu luận cuối kỳ (Lập kế hoạch E-Marcomme 1 năm) được phân bổ như thế nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Kế hoạch E-Marcomme (80đ) – Trình bày (20đ)"
        },
        {
          "id": "opt2",
          "text": "KPI (50đ) – Trình bày (50đ)"
        },
        {
          "id": "opt3",
          "text": "Chỉ chấm duy nhất điểm Ý thức học (100đ)"
        },
        {
          "id": "opt4",
          "text": "Yêu cầu bài tập nhóm (20đ) – KPI (30đ) – Kế hoạch E-Marcomme (30đ) – Trình bày (10đ) – Ý thức học (10đ)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 29 nêu rõ thang điểm 100 của Tiểu luận cuối kỳ: 20đ bài tập nhóm + 30đ KPI + 30đ Kế hoạch E-Marcomme + 10đ Trình bày + 10đ Ý thức học.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_027",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO4",
      "content": "Trong thang điểm Tiểu luận cuối kỳ (Slide 29), hai hạng mục nào chiếm tỷ trọng lớn nhất (tổng cộng 60/100 điểm)?",
      "options": [
        {
          "id": "opt1",
          "text": "Bài tập nhóm (20đ) và Trình bày (10đ)"
        },
        {
          "id": "opt2",
          "text": "Bảng KPI (30đ) và Kế hoạch E-Marcomme (30đ)"
        },
        {
          "id": "opt3",
          "text": "Trình bày (10đ) và Ý thức học (10đ)"
        },
        {
          "id": "opt4",
          "text": "Chỉ riêng phần Trình bày"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Hai trọng tâm quyết định điểm cao là hệ thống KPI đo lường có cơ sở dữ liệu (30đ) và bản Kế hoạch E-Marcomme bài bản (30đ).",
      "points": 1
    },
    {
      "id": "q_emarc_b8_028",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO4",
      "content": "Đề bài Tiểu luận cuối kỳ (Slide 29) yêu cầu xây dựng kế hoạch E-Marcomme trong khung thời gian bao lâu và dựa trên cơ sở dữ liệu nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Trong vòng 10 năm tới bằng các con số tự bịa hoàn toàn không liên quan bài tập giữa kỳ"
        },
        {
          "id": "opt2",
          "text": "Chỉ tổng kết lại quá khứ mà không lập kế hoạch tương lai"
        },
        {
          "id": "opt3",
          "text": "Trong vòng 01 năm tới, với Ngân sách và KPI được xây dựng dựa trên kết quả thực tế đã đạt được ở bài tập nhóm giữa kỳ"
        },
        {
          "id": "opt4",
          "text": "Trong vòng 1 tuần tới mà không cần ngân sách"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Đề bài yêu cầu kết nối chặt chẽ giữa dữ liệu thực tế của shop nhóm ở giữa kỳ để dự báo Ngân sách và KPI hợp lý cho 01 năm tới.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_029",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO4",
      "content": "Trong Phần 1 (Mở đầu – Khái quát ý tưởng kinh doanh, Slide 26), mục số 5 yêu cầu phân tích nội dung gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Thiết kế banner quảng cáo"
        },
        {
          "id": "opt2",
          "text": "Lập bảng lương nhân sự"
        },
        {
          "id": "opt3",
          "text": "Tính thuế thu nhập doanh nghiệp"
        },
        {
          "id": "opt4",
          "text": "Đánh giá rủi ro của dự án"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "5 mục của Phần 1 gồm: 1. Lý do hình thành dự án, 2. Thông tin tóm tắt, 3. Cách tạo ra SP/quy trình nhập hàng, 4. Khách hàng & đối tác, 5. Đánh giá rủi ro của dự án.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_030",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO4",
      "content": "Trong Phần 2 (Nội dung – Sản phẩm của dự án, Slide 26), khi so sánh sản phẩm của nhóm với các sản phẩm tương tự trên thị trường (mục 3), hai khía cạnh cần làm nổi bật là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Tính mới, sáng tạo và Sự khác biệt, độc đáo"
        },
        {
          "id": "opt2",
          "text": "Tên công ty dài hơn và logo nhiều màu hơn"
        },
        {
          "id": "opt3",
          "text": "Số lượng thành viên nhóm nhiều hơn"
        },
        {
          "id": "opt4",
          "text": "Giá vốn thấp nhất thế giới và không cần đóng gói"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Mục 3 Phần 2 yêu cầu so sánh rõ 3.1 Tính mới, sáng tạo và 3.2 Khác biệt, độc đáo.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_031",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO4",
      "content": "Tại sao trong quy trình 8 bước lập kế hoạch E-Marcomme (Slide 8), Bước 4 ('Đánh giá tình hình kinh doanh hiện tại của Shop') lại đặt TRƯỚC Bước 5 ('Thực hiện E-Marcomme Mix') và Bước 6 ('Dự toán Ngân sách')?",
      "options": [
        {
          "id": "opt1",
          "text": "Vì không thể xem số liệu shop sau khi đã lập kế hoạch"
        },
        {
          "id": "opt2",
          "text": "Vì muốn kéo dài số trang báo cáo cho đủ độ dài"
        },
        {
          "id": "opt3",
          "text": "Vì Bước 4 chỉ làm cho có, không liên quan đến Bước 5 và Bước 6"
        },
        {
          "id": "opt4",
          "text": "Để nắm rõ điểm mạnh, điểm yếu và số liệu nền tảng hiện có (traffic, CR, AOV, tỷ lệ phản hồi, hiệu suất voucher...) từ đó chọn đúng công cụ E-Marcomme Mix và phân bổ ngân sách sát thực tế"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Đánh giá đúng hiện trạng (baseline) giúp xác định chính xác nút thắt cần giải quyết (thiếu traffic, CR thấp hay vận hành yếu) trước khi quyết định đổ ngân sách vào công cụ nào.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_032",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO4",
      "content": "Trong mục 'Bán hàng & Dịch vụ' của Phân tích bán hàng Shopee (Slide 15), chỉ số 'Tỷ lệ truy cập có Chat' được định nghĩa như thế nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Tổng số lượt khách truy cập đã gửi tin nhắn chat đến shop trên tổng lượng truy cập trong khoảng thời gian đã chọn"
        },
        {
          "id": "opt2",
          "text": "Tổng số tin nhắn tự động mà shop gửi đi mỗi ngày"
        },
        {
          "id": "opt3",
          "text": "Số lần nhân viên đăng nhập vào tài khoản phụ"
        },
        {
          "id": "opt4",
          "text": "Số lượng đơn hàng bị hủy do khách không trả lời điện thoại"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 15 giải thích rõ tỷ lệ truy cập có Chat giúp đánh giá nhu cầu tư vấn của khách và đo lường hiệu quả dịch vụ khách hàng cùng tỷ lệ phản hồi và tỷ lệ chuyển đổi.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_033",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO4",
      "content": "Trong báo cáo hiệu suất Mã giảm giá của Shop (Slide 17), hai chỉ số 'Doanh số' và 'Chi phí' có điểm lưu ý quan trọng nào về phí vận chuyển và khuyến mãi khác?",
      "options": [
        {
          "id": "opt1",
          "text": "Bao gồm cả tiền lương nhân viên đóng gói"
        },
        {
          "id": "opt2",
          "text": "Chỉ tính trên các đơn hàng bị hủy"
        },
        {
          "id": "opt3",
          "text": "Không tính các đơn hàng thanh toán bằng ví ShopeePay"
        },
        {
          "id": "opt4",
          "text": "Đều bao gồm phí vận chuyển và KHÔNG bao gồm các chương trình khuyến mãi khác (tính trên các đơn đã xác nhận trong khoảng thời gian đã chọn)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 17 định nghĩa chi tiết cả Doanh số và Chi phí của Mã giảm giá đều ghi chú 'bao gồm phí vận chuyển và không bao gồm các khuyến mãi khác'.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_034",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO4",
      "content": "Khi đánh giá mục tiêu: 'Tăng lượng truy cập shop từ 2.000 lên 5.000 lượt/tháng' (không nêu mốc thời gian đạt được), mục tiêu này đang thiếu chữ cái nào trong khung SMART?",
      "options": [
        {
          "id": "opt1",
          "text": "Thiếu M (Measurable – Đo lường được)"
        },
        {
          "id": "opt2",
          "text": "Đã đầy đủ cả 5 tiêu chí SMART"
        },
        {
          "id": "opt3",
          "text": "Thiếu T (Time-bound – Thời hạn cụ thể)"
        },
        {
          "id": "opt4",
          "text": "Thiếu S (Specific – Cụ thể)"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Mục tiêu có chỉ số cụ thể (lượt truy cập) và con số đo lường (2.000 → 5.000/tháng) nhưng chưa có thời hạn cụ thể (ví dụ: trong 3 tháng tới) nên thiếu chữ T.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_035",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO4",
      "content": "Một shop mới lập có ngân sách 2 triệu đồng/tháng đặt mục tiêu 'Đạt doanh số 10 tỷ đồng ngay trong tháng đầu tiên'. Tiêu chí nào trong SMART bị vi phạm rõ rệt nhất?",
      "options": [
        {
          "id": "opt1",
          "text": "M (Measurable – Đo lường được)"
        },
        {
          "id": "opt2",
          "text": "A (Achievable – Tính khả thi)"
        },
        {
          "id": "opt3",
          "text": "T (Time-bound – Thời hạn)"
        },
        {
          "id": "opt4",
          "text": "Không vi phạm tiêu chí nào"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Mục tiêu có số đo (10 tỷ) và thời hạn (1 tháng) nhưng hoàn toàn phi thực tế với nguồn lực 2 triệu đồng của shop mới, nên vi phạm tiêu chí A (Achievable).",
      "points": 1
    },
    {
      "id": "q_emarc_b8_036",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO4",
      "content": "Trong Phần 3 mục 6 của bản Kế hoạch E-Marcomme (Slide 28), kế hoạch Marketing Mix truyền thống (4P) gồm những yếu tố nào cần triển khai đồng bộ cho dự án TMĐT?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ có Price và Promotion"
        },
        {
          "id": "opt2",
          "text": "Paid, Pending, Pack và Post"
        },
        {
          "id": "opt3",
          "text": "Plan, Print, Pay và Pass"
        },
        {
          "id": "opt4",
          "text": "Product (Sản phẩm), Price (Giá), Place (Kênh phân phối/Sàn TMĐT & Website), và Promotion (Xúc tiến/E-Marcomme Mix)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Marketing Mix 4P (Product – Price – Place – Promotion) là khung chiến thuật cốt lõi kết nối sản phẩm, định giá, kênh bán online và hoạt động xúc tiến.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_037",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO4",
      "content": "Trong mô hình Lean Canvas (Slide 27) cho một shop bán đồ ăn vặt đặc sản miền Tây trên Shopee & TikTok Shop, yếu tố 'Nguồn cung trực tiếp từ xưởng gia đình có công thức gia truyền độc quyền, giá vốn thấp hơn thị trường 20%' phù hợp nhất để điền vào ô nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Problem (Vấn đề)"
        },
        {
          "id": "opt2",
          "text": "Unfair Advantage (Lợi thế cạnh tranh độc quyền)"
        },
        {
          "id": "opt3",
          "text": "Key Metrics (Chỉ số chủ chốt)"
        },
        {
          "id": "opt4",
          "text": "Cost Structure (Cấu trúc chi phí)"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Nguồn cung độc quyền/công thức gia truyền khó bị đối thủ sao chép trong ngắn hạn chính là Unfair Advantage (Lợi thế cạnh tranh độc quyền).",
      "points": 1
    },
    {
      "id": "q_emarc_b8_038",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO4",
      "content": "Trong mô hình Lean Canvas (Slide 27), các chỉ số như 'Traffic, CR, AOV, CPO thực, NFR, Tỷ lệ giao thành công' thuộc ô nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Key Metrics (Chỉ số chủ chốt)"
        },
        {
          "id": "opt2",
          "text": "Problem (Vấn đề)"
        },
        {
          "id": "opt3",
          "text": "Solution (Giải pháp)"
        },
        {
          "id": "opt4",
          "text": "Customer Segment (Phân khúc khách hàng)"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Key Metrics là các chỉ số đo lường sức khỏe tăng trưởng và hiệu quả vận hành cốt lõi của dự án.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_039",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO4",
      "content": "Trong bảng Đo lường theo Năm (Slide 24), cấu trúc cột 'N–1 | N | N+1 (KPI)' giúp nhà quản trị thực hiện phân tích gì?",
      "options": [
        {
          "id": "opt1",
          "text": "So sánh xu hướng tăng trưởng lịch sử (N–1 sang N) để đặt mục tiêu KPI cho năm kế hoạch (N+1) một cách có cơ sở dữ liệu thay vì cảm tính"
        },
        {
          "id": "opt2",
          "text": "Xóa bỏ dữ liệu các năm cũ"
        },
        {
          "id": "opt3",
          "text": "Chỉ ghi nhận chi phí mà không cần theo dõi lợi nhuận và ROI"
        },
        {
          "id": "opt4",
          "text": "Bỏ qua tỷ lệ chuyển đổi và giá trị đơn hàng trung bình"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "So sánh theo chuỗi thời gian N–1 → N → N+1 (KPI) giúp đánh giá tốc độ tăng trưởng thực tế của Traffic, Đơn hàng, CR, AOV, Doanh thu, Chi phí, Lợi nhuận và ROI.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_040",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "HARD",
      "bloomLevel": "APPLY",
      "cloCode": "CLO4",
      "content": "Theo bảng đo lường theo tháng (Slide 25), Tháng 1 shop đạt 2.000 lượt truy cập, CR = 3%, AOV = 200.000đ, tổng chi phí 9.600.000đ. Doanh thu, Lợi nhuận và ROI của Tháng 1 lần lượt là bao nhiêu?",
      "options": [
        {
          "id": "opt1",
          "text": "Doanh thu = 6.000.000đ; Lợi nhuận = -3.600.000đ; ROI = -37,5%"
        },
        {
          "id": "opt2",
          "text": "Doanh thu = 15.000.000đ; Lợi nhuận = 5.400.000đ; ROI = 56,25%"
        },
        {
          "id": "opt3",
          "text": "Doanh thu = 12.000.000đ; Lợi nhuận = 2.400.000đ; ROI = 20%"
        },
        {
          "id": "opt4",
          "text": "Doanh thu = 12.000.000đ; Lợi nhuận = 2.400.000đ; ROI = 25%"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Đơn hàng = 2.000 × 3% = 60 đơn. Doanh thu = 60 × 200.000 = 12.000.000đ. Lợi nhuận = 12.000.000 - 9.600.000 = 2.400.000đ. ROI = 2.400.000 / 9.600.000 = 25%.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_041",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO4",
      "content": "Trong mục 4 của Phần 2 Kế hoạch E-Marcomme (Slide 26), các yếu tố 'Tên công ty (nhóm) + logo + slogan; Lĩnh vực kinh doanh; Tầm nhìn – Sứ mệnh – Giá trị cốt lõi; Mục tiêu kinh doanh dài hạn & ngắn hạn' thuộc mục lớn nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Phân tích đối thủ cạnh tranh"
        },
        {
          "id": "opt2",
          "text": "Đo lường hiệu quả hoạt động"
        },
        {
          "id": "opt3",
          "text": "Mô tả doanh nghiệp (nhóm)"
        },
        {
          "id": "opt4",
          "text": "Kế hoạch ngân sách"
        }
      ],
      "correctOptionIds": [
        "opt3"
      ],
      "explanation": "Slide 26 xếp 4 nội dung này (1.1 đến 1.4) vào mục 1. Mô tả doanh nghiệp (nhóm) của Phần 2.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_042",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO4",
      "content": "Trong mục 'Truy cập' của Phân tích bán hàng Shopee (Slide 15), Người bán có thể theo dõi dữ liệu từ hai nguồn truy cập chính nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Lượt xem và Khách truy cập vào trang chi tiết sản phẩm và trang chủ của Shop (trên Ứng dụng Shopee và Kênh Người Bán)"
        },
        {
          "id": "opt2",
          "text": "Số lượt mở ứng dụng ngân hàng của khách hàng"
        },
        {
          "id": "opt3",
          "text": "Số lượng cuộc gọi điện thoại bàn mỗi ngày"
        },
        {
          "id": "opt4",
          "text": "Lượt người đi bộ ngang qua cửa hàng vật lý ngoài phố"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Mục 4 (Truy cập) phân tích Lượt xem (Page views) và Khách truy cập (Visitors) đối với trang chi tiết sản phẩm và trang chủ Shop.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_043",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO4",
      "content": "Trong mục 5 'Marketing' của Phân tích bán hàng Shopee (Slide 15), ngoài các công cụ của Kênh Marketing Shopee, Người bán còn có thể phân tích hiệu suất của hai kênh nội dung nào?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ phân tích duy nhất Email Marketing"
        },
        {
          "id": "opt2",
          "text": "Hội chợ thương mại và Biển tấm lớn"
        },
        {
          "id": "opt3",
          "text": "Truyền hình cáp và Báo in"
        },
        {
          "id": "opt4",
          "text": "Shopee Live và Shopee Feed"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 15 nêu rõ mục 5 (Marketing) đánh giá hiệu suất các công cụ trong Kênh Marketing Shopee cùng Shopee Live và Shopee Feed.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_044",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO4",
      "content": "Tại sao trong mục 7.4 của Kế hoạch E-Marcomme (Slide 28), yếu tố 'Tồn kho an toàn' (Safety Stock) và 'Dự báo đơn theo lịch campaign' lại bắt buộc phải gắn chặt với kế hoạch E-Marcomme Mix?",
      "options": [
        {
          "id": "opt1",
          "text": "Vì tồn kho an toàn giúp không cần chạy quảng cáo nữa"
        },
        {
          "id": "opt2",
          "text": "Vì tồn kho an toàn không liên quan gì đến dòng tiền và chi phí"
        },
        {
          "id": "opt3",
          "text": "Vì Shopee phạt các shop có tồn kho trong nhà"
        },
        {
          "id": "opt4",
          "text": "Vì các đợt campaign (ngày đôi 9.9, 11.11, livestream lớn) làm đơn tăng đột biến; nếu thiếu tồn kho an toàn sẽ cháy hàng, hủy đơn và lãng phí toàn bộ ngân sách marketing đã chi"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Marketing kéo nhu cầu tăng vọt vào ngày sale; tồn kho an toàn và dự báo đơn hàng đảm bảo vận hành đáp ứng kịp, bảo vệ cả doanh thu lẫn điểm uy tín shop.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_045",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO4",
      "content": "Trong Slide 31 (Chuẩn bị cho Buổi 9 – Group Presentation), bốn đầu việc quan trọng các nhóm cần hoàn tất là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Hoàn thiện kế hoạch theo cấu trúc 3 phần; cập nhật số liệu thực tế của shop/website/MXH vào bảng KPI; chuẩn bị slide & phân công trình bày; luyện tập đúng thời gian"
        },
        {
          "id": "opt2",
          "text": "Chỉ cần 1 người thuyết trình toàn bộ không cần phân công"
        },
        {
          "id": "opt3",
          "text": "Không cần đưa số liệu thực tế vào bảng KPI"
        },
        {
          "id": "opt4",
          "text": "Xóa gian hàng Shopee trước ngày thuyết trình"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 31 hướng dẫn 4 bước chuẩn bị chuyên nghiệp cho buổi thuyết trình nhóm (Buổi 9).",
      "points": 1
    },
    {
      "id": "q_emarc_b8_046",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "ANALYZE",
      "cloCode": "CLO4",
      "content": "Khi rà soát Bước 8 (Đo lường & tối ưu) sau Tháng 1, shop nhận thấy công cụ 'Combo Khuyến Mãi' có Cost/result = 12.000đ/đơn (rất hiệu quả), còn 'Quảng cáo Shopee' có Cost/result = 65.000đ/đơn (vượt biên lãi 40.000đ/đơn). Quyết định tối ưu hợp lý nhất cho Tháng 2 là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Ngừng đo lường số liệu từ Tháng 2 trở đi"
        },
        {
          "id": "opt2",
          "text": "Mở rộng/duy trì ngân sách cho Combo Khuyến Mãi; đồng thời rà soát lại từ khóa, giá thầu, ảnh bìa và trang sản phẩm của Quảng cáo Shopee hoặc tái phân bổ ngân sách sang kênh hiệu quả hơn"
        },
        {
          "id": "opt3",
          "text": "Giữ nguyên mọi thiết lập không thay đổi gì cả năm"
        },
        {
          "id": "opt4",
          "text": "Tắt ngay Combo Khuyến Mãi và tăng gấp 5 lần tiền cho chiến dịch quảng cáo đang lỗ"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Mục tiêu cốt lõi của Bước 8 là dựa trên Cost/result và ROI thực tế để mở rộng kênh hiệu quả và tối ưu hoặc cắt giảm kênh gây lỗ.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_047",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO4",
      "content": "Trong Phần 3 mục 7 (Tổ chức kinh doanh, Slide 28), bốn tiểu mục cấu thành năng lực triển khai của dự án bao gồm những gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Chỉ có danh sách đối thủ cạnh tranh"
        },
        {
          "id": "opt2",
          "text": "Chỉ có phần đặt tên sản phẩm"
        },
        {
          "id": "opt3",
          "text": "Chỉ có 7.1 Tên logo và 7.2 Màu sắc chủ đạo"
        },
        {
          "id": "opt4",
          "text": "7.1 Xây dựng bộ máy nhân sự; 7.2 Chi phí (dự kiến); 7.3 Quy trình triển khai các hoạt động; 7.4 Kế hoạch vận hành & fulfillment"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 28 liệt kê đủ 4 tiểu mục của phần Tổ chức kinh doanh: nhân sự, chi phí dự kiến, quy trình triển khai và vận hành & fulfillment.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_048",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "REMEMBER",
      "cloCode": "CLO4",
      "content": "Trong Phần 3 mục 1 (Nghiên cứu thị trường, Slide 27), bốn tiểu mục cần trình bày là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "1.1 Cách đóng gói; 1.2 Phí rút tiền; 1.3 Trợ lý Chat; 1.4 Sao Quả Tạ"
        },
        {
          "id": "opt2",
          "text": "Chỉ cần copy 1 đoạn báo mạng không cần phân tích đối thủ"
        },
        {
          "id": "opt3",
          "text": "Chỉ cần liệt kê giá bán của shop mình"
        },
        {
          "id": "opt4",
          "text": "1.1 Tình hình của ngành; 1.2 Cơ hội phát triển của ngành; 1.3 Phân tích đối thủ cạnh tranh; 1.4 Phân tích khách hàng (phân khúc, chân dung, hành trình)"
        }
      ],
      "correctOptionIds": [
        "opt4"
      ],
      "explanation": "Slide 27 quy định rõ 4 tiểu mục của phần Nghiên cứu thị trường trong Phần 3.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_049",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "MEDIUM",
      "bloomLevel": "APPLY",
      "cloCode": "CLO4",
      "content": "Trong bảng KPI năm N+1 (Slide 24), công cụ 'Traffic ngoài sàn' (Facebook, TikTok, Website) được theo dõi bằng đơn vị kết quả (Result) chính là gì, khác với các công cụ nội sàn như Mã giảm giá hay Combo?",
      "options": [
        {
          "id": "opt1",
          "text": "Các công cụ nội sàn không đo bằng đơn hàng"
        },
        {
          "id": "opt2",
          "text": "Traffic ngoài sàn đo Result bằng lượt Click (và Cost/Click), trong khi các công cụ nội sàn như Mã giảm giá, Chương trình của Shop, Combo, Quảng cáo Shopee đo trực tiếp bằng Đơn hàng (Cost/Order)"
        },
        {
          "id": "opt3",
          "text": "Traffic ngoài sàn đo bằng số kiện hàng hoàn"
        },
        {
          "id": "opt4",
          "text": "Tất cả mọi dòng trong bảng đều không có đơn vị đo"
        }
      ],
      "correctOptionIds": [
        "opt2"
      ],
      "explanation": "Slide 24–25 ghi rõ dòng 1 (Traffic ngoài sàn) có Metric là Click, còn các dòng 2–5 (Mã giảm giá, Chương trình của Shop, Combo, Quảng cáo Shopee) có Metric là Đơn hàng.",
      "points": 1
    },
    {
      "id": "q_emarc_b8_050",
      "chapterCategory": "Buổi 8: Kế hoạch E-Marcomme",
      "difficulty": "EASY",
      "bloomLevel": "UNDERSTAND",
      "cloCode": "CLO4",
      "content": "Thông điệp tóm tắt cuối Buổi 8 (Slide 30) khẳng định giá trị lớn nhất của việc xây dựng một bản Kế hoạch E-Marcomme kỹ lưỡng là gì?",
      "options": [
        {
          "id": "opt1",
          "text": "Giúp doanh nghiệp/shop dễ dàng thực hiện, kiểm soát và đo lường kết quả một cách có hệ thống"
        },
        {
          "id": "opt2",
          "text": "Đảm bảo chắc chắn 100% không bao giờ cần điều chỉnh chiến dịch trong suốt cả năm"
        },
        {
          "id": "opt3",
          "text": "Chỉ để nộp cho đủ thủ tục rồi cất vào tủ"
        },
        {
          "id": "opt4",
          "text": "Giúp loại bỏ hoàn toàn chi phí logistics và thuế"
        }
      ],
      "correctOptionIds": [
        "opt1"
      ],
      "explanation": "Slide 30 tóm tắt: 'Một kế hoạch E-Marcomme được xây dựng kỹ lưỡng sẽ giúp cho công ty dễ dàng thực hiện, kiểm soát và đo lường kết quả.'",
      "points": 1
    }
  ]
}
EMARCOM_BANK_JSON;

    $payload = json_decode($rawJson, true);
    if (!is_array($payload) || empty($payload['course']) || !is_array($payload['questions'] ?? null)) {
        return;
    }

    $course = $payload['course'];
    $questions = $payload['questions'];
    $driver = (string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
    $insertPrefix = ($driver === 'mysql') ? 'INSERT IGNORE INTO' : 'INSERT OR IGNORE INTO';

    $startedTx = false;
    try {
        if (!$pdo->inTransaction()) {
            $pdo->beginTransaction();
            $startedTx = true;
        }

        $stmtCourse = $pdo->prepare(
            "{$insertPrefix} courses (id, code, name, semester, credits, owner_id)
             VALUES (:id, :code, :name, :semester, :credits, :owner_id)"
        );
        $stmtCourse->execute([
            ':id' => (string) ($course['id'] ?? $courseId),
            ':code' => (string) ($course['code'] ?? 'EMARCOM'),
            ':name' => (string) ($course['name'] ?? 'E-Marketing & Thương mại điện tử'),
            ':semester' => (string) ($course['semester'] ?? 'K23 - DLG'),
            ':credits' => (int) ($course['credits'] ?? 3),
            ':owner_id' => 'MASTER_ADMIN',
        ]);

        $stmtQ = $pdo->prepare(
            "{$insertPrefix} questions (
                id, course_id, owner_id, chapter_category, difficulty, type, content,
                options_json, correct_option_ids_json, explanation, clo_code, bloom_level, points
            ) VALUES (
                :id, :course_id, :owner_id, :chapter_category, :difficulty, :type, :content,
                :options_json, :correct_option_ids_json, :explanation, :clo_code, :bloom_level, :points
            )"
        );

        foreach ($questions as $q) {
            if (!is_array($q) || empty($q['id']) || empty($q['content'])) {
                continue;
            }
            $stmtQ->execute([
                ':id' => (string) $q['id'],
                ':course_id' => $courseId,
                ':owner_id' => 'MASTER_ADMIN',
                ':chapter_category' => (string) ($q['chapterCategory'] ?? 'Buổi 1: Tổng quan về E-Marketing'),
                ':difficulty' => strtoupper((string) ($q['difficulty'] ?? 'MEDIUM')),
                ':type' => 'SINGLE_CHOICE',
                ':content' => (string) $q['content'],
                ':options_json' => json_encode($q['options'] ?? [], JSON_UNESCAPED_UNICODE),
                ':correct_option_ids_json' => json_encode($q['correctOptionIds'] ?? [], JSON_UNESCAPED_UNICODE),
                ':explanation' => isset($q['explanation']) ? (string) $q['explanation'] : null,
                ':clo_code' => strtoupper((string) ($q['cloCode'] ?? '')),
                ':bloom_level' => strtoupper((string) ($q['bloomLevel'] ?? '')),
                ':points' => (float) ($q['points'] ?? 1.0),
            ]);
        }

        if ($startedTx) {
            $pdo->commit();
        }
    } catch (Throwable $e) {
        if ($startedTx && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('[VNE_EMARCOM_SEED_ERR] ' . $e->getMessage());
    }
}
