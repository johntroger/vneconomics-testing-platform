/**
 * Bản dịch Anh/Trung cho thông báo lỗi do máy chủ PHP trả về bằng tiếng Việt.
 * Thêm thông báo mới trong api/*.php thì thêm một dòng ở đây (tests/lmsTrilingual.test.ts kiểm tra).
 */
export const SERVER_MESSAGES: Record<string, readonly [en: string, zh: string]> = {
  'Hộp thư này đã nhận đủ số lần gửi thử Demo trong ngày hôm nay. Vui lòng thử lại vào ngày mai.': [
    'This mailbox has received the maximum number of demo messages today. Please try again tomorrow.',
    '该邮箱今天收到的演示邮件已达上限，请明天再试。',
  ],
  'Mạng/IP hiện tại đã đạt giới hạn gửi thử Demo hôm nay. Vui lòng đăng nhập tài khoản Giảng viên chính thức để gửi không giới hạn.': [
    'This network has reached the demo sending limit for today. Please sign in with a full instructor account to send without limits.',
    '当前网络 / IP 今天的演示发送次数已达上限。请登录正式教师账号以不受限制地发送。',
  ],
  'Action attempts không hợp lệ.': [
    'Invalid attempts action.',
    '无效的答卷操作。',
  ],
  'Action không hợp lệ.': [
    'Invalid action.',
    '无效操作。',
  ],
  'Action không được hỗ trợ.': [
    'Unsupported action.',
    '不支持该操作。',
  ],
  'Action load_status không hợp lệ.': [
    'Invalid load_status action.',
    '无效的 load_status 操作。',
  ],
  'Action mailer không hợp lệ.': [
    'Invalid mailer action.',
    '无效的邮件操作。',
  ],
  'Action media không hợp lệ.': [
    'Invalid media action.',
    '无效的媒体操作。',
  ],
  'Action proctor không hợp lệ.': [
    'Invalid proctor action.',
    '无效的监考操作。',
  ],
  'Action điểm danh không hợp lệ.': [
    'Invalid attendance action.',
    '无效的签到操作。',
  ],
  'Vui lòng nhập MSSV hợp lệ trước khi gửi phản hồi cuối buổi.': [
    'Please enter a valid student ID before submitting your exit ticket.',
    '提交课后反馈前请输入有效的学号。',
  ],
  'Thiếu mã học phần để tải cấu hình chuẩn đầu ra OBE.': [
    'Course ID is required to load OBE accreditation configuration.',
    '缺少课程编号，无法加载 OBE 学习成果配置。',
  ],
  'Dữ liệu cấu hình chuẩn đầu ra OBE chưa hợp lệ.': [
    'Invalid OBE accreditation configuration payload.',
    'OBE 学习成果配置数据无效。',
  ],
  'Thiếu thông tin lớp hoặc bài tập để tổng hợp chấm chéo.': [
    'Class ID and assignment ID are required for peer review summary.',
    '缺少班级或作业信息，无法汇总互评结果。',
  ],
  'Thiếu thông tin bài nộp khi lưu phiếu chấm chéo.': [
    'Submission metadata is required to save a peer review ballot.',
    '保存互评评分表时缺少提交作业信息。',
  ],
  'Vui lòng chọn ít nhất 1 sinh viên có email hợp lệ để gửi nhắc nhở.': [
    'Please select at least one student with a valid email address to send nudges.',
    '请至少选择一名拥有有效邮箱的学生以发送提醒。',
  ],
  'Buổi học yêu cầu bật Định vị (GPS) trên điện thoại để xác nhận đang có mặt tại lớp.': [
    'This session requires location (GPS) to be turned on to confirm you are in class.',
    '本次课需要开启手机定位 (GPS)，以确认你在教室现场。',
  ],
  'Buổi điểm danh này đã đóng. Vui lòng liên hệ giảng viên trực tiếp tại lớp.': [
    'This check-in session is closed. Please speak to your instructor in class.',
    '本次签到已关闭，请直接联系任课教师。',
  ],
  'Bài thi chưa có câu hỏi nào.': [
    'This exam has no questions yet.',
    '该试卷还没有题目。',
  ],
  'Bài thi cần ít nhất 1 câu hỏi hợp lệ.': [
    'The exam needs at least 1 valid question.',
    '试卷至少需要 1 道有效题目。',
  ],
  'Bạn chỉ có thể xóa thẻ do chính mình tạo.': [
    'You can only delete cards you created.',
    '你只能删除自己创建的卡片。',
  ],
  'Bạn chỉ được chỉnh sửa học phần do mình tạo.': [
    'You can only edit courses you created.',
    '你只能编辑自己创建的课程。',
  ],
  'Bạn không có quyền chỉnh nhạc phòng game này.': [
    'You do not have permission to change the music in this game room.',
    '你无权更改该游戏房间的音乐。',
  ],
  'Bạn không có quyền chỉnh sửa cấu hình bảng này.': [
    'You do not have permission to edit this board\'s settings.',
    '你无权修改该讨论板的设置。',
  ],
  'Bạn không có quyền chỉnh sửa thẻ này.': [
    'You do not have permission to edit this card.',
    '你无权编辑该卡片。',
  ],
  'Bạn không có quyền cập nhật phòng khảo sát này.': [
    'You do not have permission to update this poll room.',
    '你无权更新该投票房间。',
  ],
  'Bạn không có quyền mở phòng từ bài thi này.': [
    'You do not have permission to open a room from this exam.',
    '你无权使用该试卷开设房间。',
  ],
  'Bạn không có quyền nhân bản bài thi này.': [
    'You do not have permission to duplicate this exam.',
    '你无权复制该试卷。',
  ],
  'Bạn không có quyền quản trị bảng thảo luận này.': [
    'You do not have permission to manage this discussion board.',
    '你无权管理该讨论板。',
  ],
  'Bạn không có quyền sửa bài thi này.': [
    'You do not have permission to edit this exam.',
    '你无权编辑该试卷。',
  ],
  'Bạn không có quyền sửa lớp học này.': [
    'You do not have permission to edit this class.',
    '你无权编辑该班级。',
  ],
  'Bạn không có quyền thêm bài thi vào lớp này.': [
    'You do not have permission to add exams to this class.',
    '你无权向该班级添加试卷。',
  ],
  'Bạn không có quyền truy cập bộ đề của phòng game này.': [
    'You do not have permission to access this game room\'s question set.',
    '你无权访问该游戏房间的题集。',
  ],
  'Bạn không có quyền tổ chức lại phòng game này.': [
    'You do not have permission to host this game room again.',
    '你无权重新开设该游戏房间。',
  ],
  'Bạn không có quyền xem bài thi này.': [
    'You do not have permission to view this exam.',
    '你无权查看该试卷。',
  ],
  'Bạn không có quyền xem màn hình điều khiển của phòng game này.': [
    'You do not have permission to view this game room\'s host screen.',
    '你无权查看该游戏房间的主持界面。',
  ],
  'Bạn không có quyền xóa bài thi này.': [
    'You do not have permission to delete this exam.',
    '你无权删除该试卷。',
  ],
  'Bạn không có quyền xóa bình luận này.': [
    'You do not have permission to delete this comment.',
    '你无权删除该评论。',
  ],
  'Bạn không có quyền xóa bảng thảo luận này.': [
    'You do not have permission to delete this discussion board.',
    '你无权删除该讨论板。',
  ],
  'Bạn không có quyền xóa lớp học này.': [
    'You do not have permission to delete this class.',
    '你无权删除该班级。',
  ],
  'Bạn không có quyền xóa phòng game này.': [
    'You do not have permission to delete this game room.',
    '你无权删除该游戏房间。',
  ],
  'Bạn không có quyền xóa phòng khảo sát này.': [
    'You do not have permission to delete this poll room.',
    '你无权删除该投票房间。',
  ],
  'Bạn không có quyền điều khiển phòng game này.': [
    'You do not have permission to control this game room.',
    '你无权控制该游戏房间。',
  ],
  'Bạn không có quyền điều khiển phòng khảo sát này.': [
    'You do not have permission to control this poll room.',
    '你无权控制该投票房间。',
  ],
  'Bạn không thể chỉnh sửa trực tiếp đề thi mẫu hoặc đề của giảng viên khác. Hãy dùng "Nhân bản ca (Clone Ca)" hoặc "Tạo Đề thi mới".': [
    'You cannot directly edit sample exams or other instructors\' exams. Use "Clone Session" or "Create New Exam".',
    '你不能直接编辑示例试卷或其他教师的试卷，请使用“复制场次”或“新建试卷”。',
  ],
  'Bạn thao tác quá nhanh. Vui lòng chờ vài giây rồi thử lại.': [
    'You are going too fast. Please wait a few seconds and try again.',
    '操作过于频繁，请稍等几秒后重试。',
  ],
  'Bạn đã bị giảng viên mời khỏi phòng chơi này.': [
    'The instructor has removed you from this game room.',
    '你已被教师请出该游戏房间。',
  ],
  'Bạn đã gửi bình chọn cho câu hỏi này rồi.': [
    'You have already voted on this question.',
    '你已对该题投过票。',
  ],
  'Bạn đã sử dụng trợ giúp 50:50 trong trận này rồi.': [
    'You have already used the 50:50 lifeline in this game.',
    '你在本局中已使用过 50:50 求助。',
  ],
  'Bảng không tồn tại.': [
    'The board does not exist.',
    '讨论板不存在。',
  ],
  'Bảng này yêu cầu nhập Mã số sinh viên (MSSV) khi đăng ý kiến.': [
    'This board requires a student ID to post.',
    '在该讨论板发言需要填写学号。',
  ],
  'Bảng thảo luận hiện đang khóa, không nhận thêm bài đăng mới.': [
    'This discussion board is locked and not accepting new posts.',
    '该讨论板已锁定，暂不接受新帖子。',
  ],
  'Bảng đang khóa bình chọn.': [
    'Voting is locked on this board.',
    '该讨论板已锁定投票。',
  ],
  'Bảng đang khóa bình luận.': [
    'Comments are locked on this board.',
    '该讨论板已锁定评论。',
  ],
  'Bảng đang khóa di chuyển thẻ.': [
    'Moving cards is locked on this board.',
    '该讨论板已锁定卡片移动。',
  ],
  'Bảng đang khóa liên kết thẻ.': [
    'Linking cards is locked on this board.',
    '该讨论板已锁定卡片连线。',
  ],
  'Bảng đang khóa, không thể sửa thành viên nhóm.': [
    'The board is locked, so group members cannot be edited.',
    '讨论板已锁定，无法修改小组成员。',
  ],
  'Bảng đang khóa, không thể xóa thẻ.': [
    'The board is locked, so cards cannot be deleted.',
    '讨论板已锁定，无法删除卡片。',
  ],
  'Bảng đã khóa, không thể chỉnh sửa thẻ.': [
    'The board is locked, so cards cannot be edited.',
    '讨论板已锁定，无法编辑卡片。',
  ],
  'Bộ câu hỏi khảo sát phải có từ 1 đến 30 câu.': [
    'A poll must have between 1 and 30 questions.',
    '投票问卷须包含 1 至 30 道题。',
  ],
  'Ca thi này đã kết thúc.': [
    'This exam session has ended.',
    '该考试场次已结束。',
  ],
  'Chưa tới giờ mở phòng thi theo lịch hẹn.': [
    'The exam room is not open yet according to the schedule.',
    '尚未到预定的考场开放时间。',
  ],
  'Chỉ Giảng viên / Chủ bảng mới được điều khiển sân khấu thuyết trình.': [
    'Only the instructor or board owner can control the presentation stage.',
    '只有教师或讨论板所有者可以控制演讲舞台。',
  ],
  'Chỉ Quản trị viên Hệ thống (Master Admin) mới được điều chỉnh chế độ bảo vệ tải.': [
    'Only the Master Admin can change load protection.',
    '只有系统管理员 (Master Admin) 可以调整负载保护模式。',
  ],
  'Chỉ có thể chỉnh đồng hồ khi câu hỏi đang diễn ra.': [
    'The timer can only be adjusted while a question is live.',
    '只有在答题进行中才能调整计时器。',
  ],
  'Chỉ quản trị viên hệ thống mới xem được thống kê.': [
    'Only the system administrator can view these statistics.',
    '只有系统管理员可以查看统计数据。',
  ],
  'Câu hỏi cần có ít nhất 3 phương án để dùng 50:50.': [
    'A question needs at least 3 options to use 50:50.',
    '题目至少有 3 个选项才能使用 50:50。',
  ],
  'Câu hỏi đã chuyển sang lượt khác.': [
    'The question has moved to another round.',
    '题目已进入下一轮。',
  ],
  'Câu hỏi đã chuyển sang slide khác. Vui lòng tải lại.': [
    'The question has moved to another slide. Please reload.',
    '题目已切换到其他页面，请刷新。',
  ],
  'Cần ít nhất 1 câu hỏi hợp lệ để tạo phòng Game.': [
    'At least 1 valid question is needed to create a game room.',
    '创建游戏房间至少需要 1 道有效题目。',
  ],
  'Danh sách câu hỏi import đang rỗng.': [
    'The list of questions to import is empty.',
    '待导入的题目列表为空。',
  ],
  'Danh sách tiêu chí Rubric không hợp lệ.': [
    'The rubric criteria list is invalid.',
    '评分量规标准列表无效。',
  ],
  'Dữ liệu trả lời vượt quá giới hạn.': [
    'The answer data exceeds the limit.',
    '答案数据超出限制。',
  ],
  'Email hoặc mật khẩu chưa đúng.': [
    'Incorrect email or password.',
    '邮箱或密码不正确。',
  ],
  'Email này đã được đăng ký. Vui lòng đăng nhập hoặc dùng Google.': [
    'This email is already registered. Please sign in or use Google.',
    '该邮箱已注册，请直接登录或使用 Google 登录。',
  ],
  'Giảng viên đã tạm khóa bình chọn cho câu hỏi này.': [
    'The instructor has paused voting on this question.',
    '教师已暂停本题投票。',
  ],
  'Giảng viên đã tắt bình luận trên bảng này.': [
    'The instructor has turned off comments on this board.',
    '教师已关闭该讨论板的评论功能。',
  ],
  'Giảng viên đã tắt tính năng thả tim trên bảng này.': [
    'The instructor has turned off likes on this board.',
    '教师已关闭该讨论板的点赞功能。',
  ],
  'Hành động không hợp lệ (hỗ trợ action=instructor hoặc action=student).': [
    'Invalid action (use action=instructor or action=student).',
    '无效操作（支持 action=instructor 或 action=student）。',
  ],
  'Hành động không hợp lệ trên api/discussion.php.': [
    'Invalid action on api/discussion.php.',
    'api/discussion.php 上的无效操作。',
  ],
  'Hành động không hợp lệ.': [
    'Invalid action.',
    '无效操作。',
  ],
  'Không có câu hỏi hợp lệ.': [
    'There are no valid questions.',
    '没有有效题目。',
  ],
  'Không có quyền chấm lại đề thi của giảng viên khác.': [
    'You cannot regrade another instructor\'s exam.',
    '你无权重新批改其他教师的试卷。',
  ],
  'Không có quyền chấm sửa điểm bài thi của giảng viên khác.': [
    'You cannot change scores on another instructor\'s exam.',
    '你无权修改其他教师试卷的分数。',
  ],
  'Không có quyền cộng giờ cho bài thi của giảng viên khác.': [
    'You cannot add time to another instructor\'s exam.',
    '你无权为其他教师的考试加时。',
  ],
  'Không có quyền gửi lại email bài thi của giảng viên khác.': [
    'You cannot resend emails for another instructor\'s exam.',
    '你无权重新发送其他教师考试的邮件。',
  ],
  'Không có quyền nhân bản đề thi của giảng viên khác.': [
    'You cannot duplicate another instructor\'s exam.',
    '你无权复制其他教师的试卷。',
  ],
  'Không có quyền nhập phiếu OMR vào đề thi của giảng viên khác.': [
    'You cannot import OMR sheets into another instructor\'s exam.',
    '你无权向其他教师的试卷导入 OMR 答题卡。',
  ],
  'Không có quyền reset thiết bị của giảng viên khác.': [
    'You cannot reset devices for another instructor\'s exam.',
    '你无权重置其他教师考试的设备。',
  ],
  'Không có quyền sửa barem chấm câu hỏi của giảng viên khác.': [
    'You cannot edit the grading scheme of another instructor\'s question.',
    '你无权修改其他教师题目的评分标准。',
  ],
  'Không có quyền sửa ca thi của giảng viên khác.': [
    'You cannot edit another instructor\'s exam session.',
    '你无权修改其他教师的考试场次。',
  ],
  'Không có quyền thay đổi trạng thái đề thi của giảng viên khác.': [
    'You cannot change the status of another instructor\'s exam.',
    '你无权更改其他教师试卷的状态。',
  ],
  'Không có quyền thu bài kỳ thi của giảng viên khác.': [
    'You cannot collect papers for another instructor\'s exam.',
    '你无权收取其他教师考试的答卷。',
  ],
  'Không có quyền tạo/sửa ca thi cho đề của giảng viên khác.': [
    'You cannot create or edit sessions for another instructor\'s exam.',
    '你无权为其他教师的试卷创建或修改场次。',
  ],
  'Không có quyền xử lý bài thi của giảng viên khác.': [
    'You cannot process another instructor\'s exam papers.',
    '你无权处理其他教师的答卷。',
  ],
  'Không thể dùng trợ giúp 50:50 ở thời điểm này.': [
    'The 50:50 lifeline cannot be used right now.',
    '当前无法使用 50:50 求助。',
  ],
  'Không thể kết nối cơ sở dữ liệu hệ thống thi.': [
    'Could not connect to the exam database.',
    '无法连接考试系统数据库。',
  ],
  'Không thể lưu ảnh tĩnh trên máy chủ lúc này.': [
    'The server cannot save images right now.',
    '服务器暂时无法保存图片。',
  ],
  'Không thể xóa ca thi mẫu hoặc ca thi của giảng viên khác.': [
    'Sample sessions and other instructors\' sessions cannot be deleted.',
    '无法删除示例场次或其他教师的场次。',
  ],
  'Không thể xóa câu hỏi mẫu hoặc câu hỏi của giảng viên khác.': [
    'Sample questions and other instructors\' questions cannot be deleted.',
    '无法删除示例题目或其他教师的题目。',
  ],
  'Không thể xóa học phần mẫu hoặc học phần của giảng viên khác.': [
    'Sample courses and other instructors\' courses cannot be deleted.',
    '无法删除示例课程或其他教师的课程。',
  ],
  'Không thể xóa đề thi mẫu hoặc đề của giảng viên khác.': [
    'Sample exams and other instructors\' exams cannot be deleted.',
    '无法删除示例试卷或其他教师的试卷。',
  ],
  'Không tìm thấy buổi điểm danh hoặc bạn không có quyền xóa.': [
    'Check-in session not found, or you do not have permission to delete it.',
    '未找到签到场次，或你无权删除。',
  ],
  'Không tìm thấy buổi điểm danh hợp lệ.': [
    'No valid check-in session found.',
    '未找到有效的签到场次。',
  ],
  'Không tìm thấy buổi điểm danh với mã PIN này.': [
    'No check-in session found with this PIN.',
    '未找到该 PIN 码对应的签到场次。',
  ],
  'Không tìm thấy buổi điểm danh.': [
    'Check-in session not found.',
    '未找到签到场次。',
  ],
  'Không tìm thấy bài thi Kahoot.': [
    'Kahoot quiz not found.',
    '未找到 Kahoot 测验。',
  ],
  'Không tìm thấy bài thi cần cập nhật.': [
    'The exam to update was not found.',
    '未找到需要更新的试卷。',
  ],
  'Không tìm thấy bài thi gốc.': [
    'The original exam was not found.',
    '未找到原始试卷。',
  ],
  'Không tìm thấy bài thi hợp lệ trên hệ thống.': [
    'No valid exam found in the system.',
    '系统中未找到有效试卷。',
  ],
  'Không tìm thấy bài thi.': [
    'Exam not found.',
    '未找到试卷。',
  ],
  'Không tìm thấy bình luận.': [
    'Comment not found.',
    '未找到评论。',
  ],
  'Không tìm thấy bảng thảo luận với mã PIN này.': [
    'No discussion board found with this PIN.',
    '未找到该 PIN 码对应的讨论板。',
  ],
  'Không tìm thấy bảng thảo luận.': [
    'Discussion board not found.',
    '未找到讨论板。',
  ],
  'Không tìm thấy bảng.': [
    'Board not found.',
    '未找到讨论板。',
  ],
  'Không tìm thấy ca thi thuộc đề thi này.': [
    'No session found for this exam.',
    '未找到该试卷的考试场次。',
  ],
  'Không tìm thấy ca thi.': [
    'Exam session not found.',
    '未找到考试场次。',
  ],
  'Không tìm thấy câu hỏi hiện tại.': [
    'The current question was not found.',
    '未找到当前题目。',
  ],
  'Không tìm thấy câu hỏi.': [
    'Question not found.',
    '未找到题目。',
  ],
  'Không tìm thấy câu trả lời cần chấm lại.': [
    'The answer to regrade was not found.',
    '未找到需要重新批改的答案。',
  ],
  'Không tìm thấy cột nhóm.': [
    'Group column not found.',
    '未找到小组栏。',
  ],
  'Không tìm thấy kỳ thi nguồn để nhân bản.': [
    'The source exam to duplicate was not found.',
    '未找到可供复制的源考试。',
  ],
  'Không tìm thấy kỳ thi.': [
    'Exam not found.',
    '未找到考试。',
  ],
  'Không tìm thấy lớp cố định hoặc bạn không có quyền truy cập.': [
    'Permanent class not found, or you do not have access.',
    '未找到固定班级，或你无权访问。',
  ],
  'Không tìm thấy lớp cố định thuộc tài khoản của bạn.': [
    'No permanent class found under your account.',
    '你的账号下未找到固定班级。',
  ],
  'Không tìm thấy lớp học phần hoặc bạn không có quyền truy cập.': [
    'Course class not found, or you do not have access.',
    '未找到课程班，或你无权访问。',
  ],
  'Không tìm thấy lớp học phần.': [
    'Course class not found.',
    '未找到课程班。',
  ],
  'Không tìm thấy lớp điểm danh.': [
    'Attendance class not found.',
    '未找到签到班级。',
  ],
  'Không tìm thấy phiên thi.': [
    'Exam attempt not found.',
    '未找到考试会话。',
  ],
  'Không tìm thấy phiên thuyết trình.': [
    'Presentation session not found.',
    '未找到演讲场次。',
  ],
  'Không tìm thấy phòng game gốc.': [
    'The original game room was not found.',
    '未找到原始游戏房间。',
  ],
  'Không tìm thấy phòng game.': [
    'Game room not found.',
    '未找到游戏房间。',
  ],
  'Không tìm thấy phòng khảo sát với mã PIN này.': [
    'No poll room found with this PIN.',
    '未找到该 PIN 码对应的投票房间。',
  ],
  'Không tìm thấy phòng khảo sát.': [
    'Poll room not found.',
    '未找到投票房间。',
  ],
  'Không tìm thấy phòng thi với mã PIN này.': [
    'No exam room found with this PIN.',
    '未找到该 PIN 码对应的考场。',
  ],
  'Không tìm thấy phòng thuyết trình với mã PIN này.': [
    'No presentation room found with this PIN.',
    '未找到该 PIN 码对应的演讲房间。',
  ],
  'Không tìm thấy thẻ bài đăng.': [
    'Post card not found.',
    '未找到帖子卡片。',
  ],
  'Không tìm thấy thẻ để bình luận.': [
    'The card to comment on was not found.',
    '未找到要评论的卡片。',
  ],
  'Không tìm thấy thẻ.': [
    'Card not found.',
    '未找到卡片。',
  ],
  'Không tìm thấy trang cá nhân giảng viên này.': [
    'This instructor profile was not found.',
    '未找到该教师主页。',
  ],
  'Không tìm thấy trang cá nhân sinh viên này.': [
    'This student profile was not found.',
    '未找到该学生主页。',
  ],
  'Không tìm thấy đề thi gốc.': [
    'The original exam was not found.',
    '未找到原始试卷。',
  ],
  'Không tìm thấy đề thi sau khi lưu.': [
    'The exam was not found after saving.',
    '保存后未找到该试卷。',
  ],
  'Không tìm thấy đề thi.': [
    'Exam not found.',
    '未找到试卷。',
  ],
  'Không xác định được mã trình duyệt (Browser ID) hợp lệ.': [
    'Could not identify a valid Browser ID.',
    '无法识别有效的浏览器标识 (Browser ID)。',
  ],
  'Kết quả CAPTCHA chưa đúng. Vui lòng tính lại hoặc bấm làm mới.': [
    'The CAPTCHA answer is incorrect. Please recalculate or refresh.',
    '验证码结果不正确，请重新计算或点击刷新。',
  ],
  'Lỗi khởi tạo bài thi. Vui lòng thử lại sau giây lát.': [
    'Could not start the exam. Please try again shortly.',
    '考试初始化失败，请稍后重试。',
  ],
  'Lớp học không tồn tại.': [
    'The class does not exist.',
    '班级不存在。',
  ],
  'Lớp học đích không hợp lệ.': [
    'The target class is invalid.',
    '目标班级无效。',
  ],
  'Máy chủ chưa cấu hình Google OAuth Client ID (google_client_id trong .exam_config.php).': [
    'The server has no Google OAuth Client ID configured (google_client_id in .exam_config.php).',
    '服务器尚未配置 Google OAuth Client ID（.exam_config.php 中的 google_client_id）。',
  ],
  'Mã CAPTCHA không hợp lệ. Vui lòng bấm làm mới và thử lại.': [
    'Invalid CAPTCHA. Please refresh and try again.',
    '验证码无效，请刷新后重试。',
  ],
  'Mã CAPTCHA này đã được sử dụng. Vui lòng bấm làm mới và nhập lại.': [
    'This CAPTCHA has already been used. Please refresh and enter a new one.',
    '该验证码已被使用，请刷新后重新输入。',
  ],
  'Mã CAPTCHA đã hết hạn. Vui lòng bấm làm mới và nhập lại.': [
    'The CAPTCHA has expired. Please refresh and enter a new one.',
    '验证码已过期，请刷新后重新输入。',
  ],
  'Mã PIN bảng thảo luận không tồn tại.': [
    'This discussion board PIN does not exist.',
    '该讨论板 PIN 码不存在。',
  ],
  'Mã PIN không tồn tại hoặc trò chơi đã kết thúc.': [
    'The PIN does not exist or the game has ended.',
    'PIN 码不存在或游戏已结束。',
  ],
  'Mã PIN khảo sát không tồn tại hoặc đã bị đóng.': [
    'The poll PIN does not exist or the poll is closed.',
    '投票 PIN 码不存在或已关闭。',
  ],
  'Mã PIN khảo sát phải gồm 6 chữ số.': [
    'The poll PIN must have 6 digits.',
    '投票 PIN 码必须为 6 位数字。',
  ],
  'Mã PIN điểm danh không hợp lệ.': [
    'Invalid check-in PIN.',
    '签到 PIN 码无效。',
  ],
  'Mã QR đã hết hạn (quá chu kỳ làm mới). Vui lòng quét lại mã QR mới nhất trên màn chiếu.': [
    'The QR code has expired. Please scan the latest code on the projector screen.',
    '二维码已过期，请重新扫描投影屏幕上的最新二维码。',
  ],
  'Mã học phần và tên học phần không được để trống.': [
    'Course code and course name are required.',
    '课程代码和课程名称不能为空。',
  ],
  'Mật khẩu điểm danh (Passcode) chưa đúng. Vui lòng kiểm tra lại với giảng viên.': [
    'Incorrect check-in passcode. Please check with your instructor.',
    '签到口令不正确，请向教师确认。',
  ],
  'Mỗi bài thi chỉ được phép đính chính email tối đa 1 lần.': [
    'The email can be corrected only once per exam attempt.',
    '每份答卷最多只能更正 1 次邮箱。',
  ],
  'Mức tải không hợp lệ (AUTO, NORMAL, ELEVATED, HIGH, CRITICAL).': [
    'Invalid load level (AUTO, NORMAL, ELEVATED, HIGH, CRITICAL).',
    '无效的负载级别（AUTO、NORMAL、ELEVATED、HIGH、CRITICAL）。',
  ],
  'Ngày sinh hoặc Email xác thực không khớp với hồ sơ sinh viên.': [
    'The date of birth or email does not match the student record.',
    '出生日期或验证邮箱与学生档案不符。',
  ],
  'Người chơi không hợp lệ.': [
    'Invalid player.',
    '无效的玩家。',
  ],
  'Người chơi không tồn tại hoặc đã bị mời ra khỏi phòng.': [
    'The player does not exist or has been removed from the room.',
    '玩家不存在或已被请出房间。',
  ],
  'Payload JSON không hợp lệ.': [
    'Invalid JSON payload.',
    '无效的 JSON 数据。',
  ],
  'Phiên giảng viên không hợp lệ hoặc đã hết hạn. Vui lòng đăng nhập lại.': [
    'Your instructor session is invalid or has expired. Please sign in again.',
    '教师会话无效或已过期，请重新登录。',
  ],
  'Phiên làm bài không hợp lệ hoặc đã hết hạn. Vui lòng đăng nhập lại phòng thi.': [
    'Your exam session is invalid or has expired. Please sign in to the exam room again.',
    '考试会话无效或已过期，请重新进入考场。',
  ],
  'Phiên thuyết trình này đã đóng chấm điểm.': [
    'Scoring for this presentation session is closed.',
    '该演讲场次已关闭评分。',
  ],
  'Phiên đã đóng đánh giá.': [
    'Evaluation for this session is closed.',
    '该场次已关闭评价。',
  ],
  'Phòng chơi đã khóa, không thể tham gia thêm.': [
    'The game room is locked and cannot take more players.',
    '游戏房间已锁定，无法继续加入。',
  ],
  'Phòng game gốc không có câu hỏi.': [
    'The original game room has no questions.',
    '原始游戏房间没有题目。',
  ],
  'Phòng game không tồn tại hoặc đã kết thúc.': [
    'The game room does not exist or has ended.',
    '游戏房间不存在或已结束。',
  ],
  'Phòng khảo sát không tồn tại.': [
    'The poll room does not exist.',
    '投票房间不存在。',
  ],
  'Phòng khảo sát đã kết thúc.': [
    'The poll has ended.',
    '投票已结束。',
  ],
  'Phòng khảo sát ẩn danh này đã hết hạn.': [
    'This anonymous poll room has expired.',
    '该匿名投票房间已过期。',
  ],
  'Phòng này yêu cầu nhập Mã số sinh viên (MSSV).': [
    'This room requires a student ID.',
    '该房间需要填写学号。',
  ],
  'Phòng thi đang ở chế độ Phòng chờ điểm danh. Vui lòng đợi Giảng viên bấm Phát đề.': [
    'The exam room is in waiting mode. Please wait for the instructor to release the exam.',
    '考场处于候考签到状态，请等待教师发放试卷。',
  ],
  'Phản hồi cảm xúc không hợp lệ.': [
    'Invalid reaction.',
    '无效的表情回应。',
  ],
  'Quyết định không hợp lệ.': [
    'Invalid decision.',
    '无效的处理决定。',
  ],
  'Reaction không hợp lệ.': [
    'Invalid reaction.',
    '无效的表情回应。',
  ],
  'Sai mã PIN giám thị tại chỗ.': [
    'Incorrect on-site proctor PIN.',
    '现场监考 PIN 码错误。',
  ],
  'Sai mật mã quản trị giảng viên.': [
    'Incorrect instructor passcode.',
    '教师管理口令错误。',
  ],
  'Thiếu ID bình luận.': [
    'Missing comment ID.',
    '缺少评论 ID。',
  ],
  'Thiếu ID bảng hoặc cột nhóm.': [
    'Missing board or group column ID.',
    '缺少讨论板或小组栏 ID。',
  ],
  'Thiếu ID bảng thảo luận.': [
    'Missing discussion board ID.',
    '缺少讨论板 ID。',
  ],
  'Thiếu ID bộ Rubric.': [
    'Missing rubric ID.',
    '缺少评分量规 ID。',
  ],
  'Thiếu ID hoặc mã PIN bảng thảo luận.': [
    'Missing discussion board ID or PIN.',
    '缺少讨论板 ID 或 PIN 码。',
  ],
  'Thiếu ID phiên.': [
    'Missing session ID.',
    '缺少场次 ID。',
  ],
  'Thiếu ID thẻ bài đăng.': [
    'Missing post card ID.',
    '缺少帖子卡片 ID。',
  ],
  'Thiếu ID thẻ cần xóa.': [
    'Missing ID of the card to delete.',
    '缺少待删除卡片的 ID。',
  ],
  'Thiếu ID thẻ.': [
    'Missing card ID.',
    '缺少卡片 ID。',
  ],
  'Thiếu MSSV hoặc Email sinh viên.': [
    'Missing student ID or email.',
    '缺少学号或学生邮箱。',
  ],
  'Thiếu attemptId hoặc avatarId không hợp lệ.': [
    'Missing attemptId or invalid avatarId.',
    '缺少 attemptId 或 avatarId 无效。',
  ],
  'Thiếu attemptId hoặc mã PIN giải cứu.': [
    'Missing attemptId or rescue PIN.',
    '缺少 attemptId 或解锁 PIN 码。',
  ],
  'Thiếu attemptId hoặc questionId.': [
    'Missing attemptId or questionId.',
    '缺少 attemptId 或 questionId。',
  ],
  'Thiếu attemptId.': [
    'Missing attemptId.',
    '缺少 attemptId。',
  ],
  'Thiếu classId hoặc config.': [
    'Missing classId or config.',
    '缺少 classId 或 config。',
  ],
  'Thiếu classId hoặc danh sách điểm cần ghi.': [
    'Missing classId or the list of points to record.',
    '缺少 classId 或待记录的积分列表。',
  ],
  'Thiếu classId.': [
    'Missing classId.',
    '缺少 classId。',
  ],
  'Thiếu courseId, tiêu đề kỳ thi hoặc roomPin.': [
    'Missing courseId, exam title or roomPin.',
    '缺少 courseId、考试标题或 roomPin。',
  ],
  'Thiếu dữ liệu question.': [
    'Missing question data.',
    '缺少题目数据。',
  ],
  'Thiếu entryId.': [
    'Missing entryId.',
    '缺少 entryId。',
  ],
  'Thiếu examId cần chấm lại.': [
    'Missing examId to regrade.',
    '缺少需要重新批改的 examId。',
  ],
  'Thiếu examId, studentCode hoặc danh sách câu trả lời OMR.': [
    'Missing examId, studentCode or the OMR answer list.',
    '缺少 examId、studentCode 或 OMR 答案列表。',
  ],
  'Thiếu examId, tên ca thi hoặc mã PIN.': [
    'Missing examId, session name or PIN.',
    '缺少 examId、场次名称或 PIN 码。',
  ],
  'Thiếu id ca thi.': [
    'Missing session ID.',
    '缺少考试场次 ID。',
  ],
  'Thiếu id câu hỏi.': [
    'Missing question ID.',
    '缺少题目 ID。',
  ],
  'Thiếu id học phần.': [
    'Missing course ID.',
    '缺少课程 ID。',
  ],
  'Thiếu id kỳ thi.': [
    'Missing exam ID.',
    '缺少考试 ID。',
  ],
  'Thiếu mã PIN.': [
    'Missing PIN.',
    '缺少 PIN 码。',
  ],
  'Thiếu mã lớp.': [
    'Missing class code.',
    '缺少班级代码。',
  ],
  'Thiếu mã xác thực từ Google.': [
    'Missing Google credential.',
    '缺少 Google 验证凭据。',
  ],
  'Thiếu questionId hoặc gradingRubric.': [
    'Missing questionId or gradingRubric.',
    '缺少 questionId 或 gradingRubric。',
  ],
  'Thiếu sessionId.': [
    'Missing sessionId.',
    '缺少 sessionId。',
  ],
  'Thiếu tham số classId.': [
    'Missing classId parameter.',
    '缺少 classId 参数。',
  ],
  'Thiếu thông tin bình chọn thẻ.': [
    'Missing card vote details.',
    '缺少卡片投票信息。',
  ],
  'Thiếu thông tin phòng khảo sát.': [
    'Missing poll room details.',
    '缺少投票房间信息。',
  ],
  'Thiếu thông tin phòng, nhóm, MSSV hoặc mã thiết bị.': [
    'Missing room, group, student ID or device ID.',
    '缺少房间、小组、学号或设备标识。',
  ],
  'Thiếu tên người dùng (username).': [
    'Missing username.',
    '缺少用户名。',
  ],
  'Thiếu định danh thiết bị.': [
    'Missing device ID.',
    '缺少设备标识。',
  ],
  'Thẻ không tồn tại.': [
    'The card does not exist.',
    '卡片不存在。',
  ],
  'Trò chơi đang tạm dừng, vui lòng chờ giảng viên tiếp tục.': [
    'The game is paused. Please wait for the instructor to resume.',
    '游戏已暂停，请等待教师继续。',
  ],
  'Trạng thái kỳ thi không hợp lệ.': [
    'Invalid exam status.',
    '无效的考试状态。',
  ],
  'Trợ giúp 50:50 chỉ áp dụng cho câu hỏi chọn 1 đáp án.': [
    '50:50 works only for single-answer questions.',
    '50:50 求助仅适用于单选题。',
  ],
  'Tài khoản Demo chỉ dùng để trải nghiệm đề mẫu. Vui lòng đăng ký hoặc đăng nhập bằng Email / Google để tạo và quản lý đề thi chính thức.': [
    'The demo account is only for trying sample exams. Please register or sign in with email or Google to create and manage real exams.',
    '演示账号仅用于体验示例试卷。请使用邮箱或 Google 注册或登录，以创建和管理正式考试。',
  ],
  'Tài khoản này đăng ký qua Google. Vui lòng bấm "Đăng nhập bằng Google".': [
    'This account was registered with Google. Please use "Sign in with Google".',
    '该账号通过 Google 注册，请点击“使用 Google 登录”。',
  ],
  'Tài khoản đang thi trên một thiết bị hoặc trình duyệt khác. Liên hệ giám thị để reset thiết bị.': [
    'This account is taking the exam on another device or browser. Ask the proctor to reset the device.',
    '该账号正在其他设备或浏览器上考试，请联系监考人员重置设备。',
  ],
  'Tính năng Lớp cố định & Sổ điểm tích lũy chỉ dành cho tài khoản giáo viên chính thức.': [
    'Permanent classes and cumulative gradebooks are only for full instructor accounts.',
    '固定班级与累计成绩册功能仅限正式教师账号使用。',
  ],
  'Tổng tỷ lệ % đóng góp nội bộ nhóm phải đúng bằng 100%.': [
    'Contribution percentages within the group must add up to exactly 100%.',
    '组内贡献百分比之和必须恰好为 100%。',
  ],
  'Tổng tỷ lệ đóng góp nội bộ nhóm phải đúng bằng 100%.': [
    'Contribution shares within the group must add up to exactly 100%.',
    '组内贡献比例之和必须恰好为 100%。',
  ],
  'Vui lòng chạm chọn một vị trí trên ma trận 2 trục.': [
    'Please tap a position on the two-axis matrix.',
    '请在双轴矩阵上点选一个位置。',
  ],
  'Vui lòng chọn 2 thẻ khác nhau để nối ý tưởng.': [
    'Please choose 2 different cards to link.',
    '请选择两张不同的卡片进行连线。',
  ],
  'Vui lòng chọn Lớp học phần và đảm bảo có ít nhất 1 sinh viên có điểm.': [
    'Please choose a course class with at least 1 student who has a score.',
    '请选择课程班，并确保至少有 1 名学生有分数。',
  ],
  'Vui lòng chọn Lớp học phần và đảm bảo có ít nhất 1 sinh viên đủ MSSV & điểm thưởng.': [
    'Please choose a course class with at least 1 student who has a student ID and bonus points.',
    '请选择课程班，并确保至少有 1 名学生具备学号和加分。',
  ],
  'Vui lòng chọn lớp học cho bài thi.': [
    'Please choose a class for the exam.',
    '请为试卷选择班级。',
  ],
  'Vui lòng chọn mức đánh giá.': [
    'Please choose a rating.',
    '请选择评价等级。',
  ],
  'Vui lòng chọn ít nhất một đáp án.': [
    'Please choose at least one answer.',
    '请至少选择一个答案。',
  ],
  'Vui lòng nhập MSSV và phân bổ đủ 100% tỷ lệ đóng góp.': [
    'Please enter your student ID and allocate the full 100% of contributions.',
    '请输入学号，并将贡献比例分配至 100%。',
  ],
  'Vui lòng nhập Ngày sinh (DD/MM/YYYY) hoặc Email để xác thực danh tính.': [
    'Please enter your date of birth (DD/MM/YYYY) or email to verify your identity.',
    '请输入出生日期 (DD/MM/YYYY) 或邮箱以验证身份。',
  ],
  'Vui lòng nhập Tên lớp cố định.': [
    'Please enter a name for the permanent class.',
    '请输入固定班级名称。',
  ],
  'Vui lòng nhập Tên lớp điểm danh.': [
    'Please enter a name for the attendance class.',
    '请输入签到班级名称。',
  ],
  'Vui lòng nhập họ và tên giảng viên (tối thiểu 2 ký tự).': [
    'Please enter the instructor\'s full name (at least 2 characters).',
    '请输入教师姓名（至少 2 个字符）。',
  ],
  'Vui lòng nhập kết quả mã xác nhận CAPTCHA.': [
    'Please enter the CAPTCHA answer.',
    '请输入验证码结果。',
  ],
  'Vui lòng nhập mã PIN bảng thảo luận.': [
    'Please enter the discussion board PIN.',
    '请输入讨论板 PIN 码。',
  ],
  'Vui lòng nhập mã PIN phòng thi.': [
    'Please enter the exam room PIN.',
    '请输入考场 PIN 码。',
  ],
  'Vui lòng nhập mã PIN phòng thuyết trình.': [
    'Please enter the presentation room PIN.',
    '请输入演讲房间 PIN 码。',
  ],
  'Vui lòng nhập mã PIN và tên hiển thị.': [
    'Please enter the PIN and a display name.',
    '请输入 PIN 码和显示名称。',
  ],
  'Vui lòng nhập mã PIN.': [
    'Please enter the PIN.',
    '请输入 PIN 码。',
  ],
  'Vui lòng nhập mật mã giảng viên hoặc đăng nhập bằng Email / Google.': [
    'Please enter the instructor passcode or sign in with email or Google.',
    '请输入教师口令，或使用邮箱 / Google 登录。',
  ],
  'Vui lòng nhập nội dung bình luận phản biện.': [
    'Please enter your critique comment.',
    '请输入评议内容。',
  ],
  'Vui lòng nhập nội dung phản hồi.': [
    'Please enter your response.',
    '请输入回复内容。',
  ],
  'Vui lòng nhập tiêu đề bảng thảo luận.': [
    'Please enter a title for the discussion board.',
    '请输入讨论板标题。',
  ],
  'Vui lòng nhập tiêu đề, nội dung hoặc đính kèm ảnh / liên kết.': [
    'Please enter a title or content, or attach an image or link.',
    '请输入标题、内容，或附上图片 / 链接。',
  ],
  'Vui lòng nhập tên bài thi Kahoot.': [
    'Please enter a name for the Kahoot quiz.',
    '请输入 Kahoot 测验名称。',
  ],
  'Vui lòng nhập tên bộ Rubric và ít nhất 1 tiêu chí.': [
    'Please enter a rubric name and at least 1 criterion.',
    '请输入评分量规名称和至少 1 项标准。',
  ],
  'Vui lòng nhập tên lớp học.': [
    'Please enter a class name.',
    '请输入班级名称。',
  ],
  'Vui lòng nhập tên phiên thuyết trình.': [
    'Please enter a name for the presentation session.',
    '请输入演讲场次名称。',
  ],
  'Vui lòng nhập ít nhất 1 từ khóa.': [
    'Please enter at least 1 keyword.',
    '请至少输入 1 个关键词。',
  ],
  'Vui lòng nhập đầy đủ MSSV để chấm điểm nhóm đang trình bày.': [
    'Please enter your student ID to score the presenting group.',
    '请输入学号，以便为正在展示的小组评分。',
  ],
  'Vui lòng nhập đầy đủ MSSV, Họ đệm, Tên và Lớp học.': [
    'Please enter your student ID, last name, first name and class.',
    '请完整填写学号、姓、名和班级。',
  ],
  'Vui lòng nhập đầy đủ MSSV, nhóm và tỷ lệ % đóng góp.': [
    'Please enter your student ID, group and contribution percentages.',
    '请完整填写学号、小组和贡献百分比。',
  ],
  'Vui lòng nhập đầy đủ Mã PIN buổi học và Mã số sinh viên.': [
    'Please enter both the session PIN and your student ID.',
    '请完整填写课堂 PIN 码和学号。',
  ],
  'Vui lòng nhập đầy đủ Mã lớp học phần và MSSV / Mã học sinh.': [
    'Please enter both the course class code and your student ID.',
    '请完整填写课程班代码和学号。',
  ],
  'Vui lòng nhập địa chỉ Email hợp lệ để nhận thư thử nghiệm.': [
    'Please enter a valid email address to receive the test message.',
    '请输入有效邮箱地址以接收测试邮件。',
  ],
  'Vui lòng xếp hạng đầy đủ các lựa chọn.': [
    'Please rank all of the options.',
    '请对所有选项完成排序。',
  ],
  'Vui lòng đăng nhập tài khoản Giảng viên để lưu bộ Rubric riêng.': [
    'Please sign in as an instructor to save your own rubric.',
    '请登录教师账号以保存自己的评分量规。',
  ],
  'Vui lòng đăng nhập tài khoản Giảng viên để đồng bộ điểm vào Sổ Điểm Lớp.': [
    'Please sign in as an instructor to sync points to the class gradebook.',
    '请登录教师账号以将积分同步至班级成绩册。',
  ],
  'Vui lòng đăng nhập để xóa bộ Rubric.': [
    'Please sign in to delete the rubric.',
    '请登录后再删除评分量规。',
  ],
  'Yêu cầu POST cho tra cứu hộ chiếu học tập.': [
    'Learning passport lookup requires a POST request.',
    '查询学习护照需使用 POST 请求。',
  ],
  'Yêu cầu POST.': [
    'A POST request is required.',
    '需使用 POST 请求。',
  ],
  'Đã hết thời gian trả lời câu hỏi này.': [
    'Time is up for this question.',
    '本题答题时间已结束。',
  ],
  'Đã hết thời gian trả lời.': [
    'Time is up.',
    '答题时间已结束。',
  ],
  'Đã quá cửa sổ 5 phút đính chính email sau khi nộp bài.': [
    'The 5-minute window to correct your email after submitting has passed.',
    '交卷后 5 分钟的邮箱更正时间已过。',
  ],
  'Địa chỉ Email không hợp lệ.': [
    'Invalid email address.',
    '邮箱地址无效。',
  ],
  'Địa chỉ email không hợp lệ.': [
    'Invalid email address.',
    '邮箱地址无效。',
  ],
  'Địa chỉ email mới không hợp lệ.': [
    'The new email address is invalid.',
    '新邮箱地址无效。',
  ],
  'Ảnh tải lên không hợp lệ hoặc vượt quá dung lượng cho phép.': [
    'The uploaded image is invalid or too large.',
    '上传的图片无效或超出允许大小。',
  ],
  'Ảnh/bản vẽ đính kèm không hợp lệ hoặc vượt quá giới hạn dung lượng (tối đa ~1.2MB sau nén).': [
    'The attached image or drawing is invalid or too large (max ~1.2MB after compression).',
    '附加的图片 / 手绘无效或超出大小限制（压缩后最大约 1.2MB）。',
  ],
  'Không thể xác thực tài khoản Google. Vui lòng thử lại.': [
    'Could not verify the Google account. Please try again.',
    '无法验证 Google 账号，请重试。',
  ],
  'Bạn chưa có quyền ghi nhận tiến độ ở lớp này.': [
    'You cannot record progress in this class yet.',
    '你暂无权在该班级记录学习进度。',
  ],
  'Bạn chưa tham gia lớp này hoặc đang chờ giảng viên duyệt.': [
    'You have not joined this class, or are waiting for approval.',
    '你尚未加入该班级，或正在等待教师审核。',
  ],
  'Bạn chưa tham gia lớp này.': [
    'You have not joined this class.',
    '你尚未加入该班级。',
  ],
  'Bạn không có quyền thao tác trên lớp LMS này.': [
    'You do not have permission to manage this LMS class.',
    '你无权操作该 LMS 班级。',
  ],
  'Chỉ Master Admin mới có quyền nâng/hạ gói Premium cho giảng viên.': [
    'Only the Master Admin can change an instructor\'s Premium plan.',
    '只有 Master Admin 可以调整教师的 Premium 套餐。',
  ],
  'Chỉ chấp nhận định dạng tệp .h5p hợp lệ.': [
    'Only valid .h5p files are accepted.',
    '仅接受有效的 .h5p 文件。',
  ],
  'Dung lượng gói .h5p vượt quá giới hạn 25 MB.': [
    'The .h5p package exceeds the 25 MB limit.',
    '.h5p 包超过 25 MB 限制。',
  ],
  'Email hoặc mật khẩu không chính xác.': [
    'Incorrect email or password.',
    '邮箱或密码不正确。',
  ],
  'Email không hợp lệ.': [
    'Invalid email.',
    '邮箱无效。',
  ],
  'Email này đã được đăng ký. Vui lòng chuyển sang tab Đăng nhập.': [
    'This email is already registered. Please switch to the Sign in tab.',
    '该邮箱已注册，请切换到登录标签页。',
  ],
  'Gói .h5p chứa quá nhiều tệp con (tối đa 800 tệp).': [
    'The .h5p package contains too many files (800 maximum).',
    '.h5p 包内文件过多（最多 800 个）。',
  ],
  'Gói .h5p sau giải nén vượt quá giới hạn 80 MB.': [
    'The unpacked .h5p package exceeds the 80 MB limit.',
    '.h5p 包解压后超过 80 MB 限制。',
  ],
  'Họ tên không được để trống.': [
    'Full name is required.',
    '姓名不能为空。',
  ],
  'Không thể mở gói .h5p (tệp có thể bị hỏng).': [
    'Could not open the .h5p package (it may be damaged).',
    '无法打开 .h5p 包（文件可能已损坏）。',
  ],
  'Không tìm thấy khóa học.': [
    'Course not found.',
    '未找到课程。',
  ],
  'Không tìm thấy lớp LMS.': [
    'LMS class not found.',
    '未找到 LMS 班级。',
  ],
  'Không tìm thấy lớp học.': [
    'Class not found.',
    '未找到班级。',
  ],
  'Không tìm thấy lớp ôn tập với mã này.': [
    'No class found with this code.',
    '未找到该代码对应的班级。',
  ],
  'Không tìm thấy tệp .h5p tải lên.': [
    'No uploaded .h5p file was found.',
    '未找到上传的 .h5p 文件。',
  ],
  'Lớp này hiện đang khóa nhận sinh viên mới.': [
    'This class is not accepting new students right now.',
    '该班级目前不接收新学生。',
  ],
  'Máy chủ PHP chưa bật extension ZipArchive để giải nén gói .h5p.': [
    'The PHP server does not have the ZipArchive extension needed to unpack .h5p files.',
    'PHP 服务器未启用解压 .h5p 包所需的 ZipArchive 扩展。',
  ],
  'Máy chủ chưa cấu hình Google Sign-In.': [
    'Google Sign-In is not configured on the server.',
    '服务器尚未配置 Google 登录。',
  ],
  'Máy chủ không thể tạo thư mục lưu gói H5P.': [
    'The server could not create a folder for the H5P package.',
    '服务器无法创建 H5P 包的存储目录。',
  ],
  'Mật khẩu cần tối thiểu 6 ký tự.': [
    'The password must have at least 6 characters.',
    '密码至少需要 6 个字符。',
  ],
  'Nội dung phản hồi không được để trống.': [
    'The reply cannot be empty.',
    '回复内容不能为空。',
  ],
  'Số sao đánh giá phải từ 1 đến 5.': [
    'The rating must be from 1 to 5 stars.',
    '评分必须为 1 到 5 星。',
  ],
  'Thiếu email hoặc instructorId.': [
    'Missing email or instructorId.',
    '缺少邮箱或 instructorId。',
  ],
  'Thiếu itemId hoặc studentId.': [
    'Missing itemId or studentId.',
    '缺少 itemId 或 studentId。',
  ],
  'Thiếu moduleId.': [
    'Missing moduleId.',
    '缺少 moduleId。',
  ],
  'Thiếu mã khóa học (classId).': [
    'Missing course ID (classId).',
    '缺少课程标识 (classId)。',
  ],
  'Thiếu mã khóa học.': [
    'Missing course ID.',
    '缺少课程标识。',
  ],
  'Trạng thái không hợp lệ.': [
    'Invalid status.',
    '无效状态。',
  ],
  'Tài khoản này đăng ký bằng Gmail (Google). Vui lòng bấm "Tiếp tục với Google" để đăng nhập.': [
    'This account was registered with Gmail (Google). Please use "Continue with Google" to sign in.',
    '该账号通过 Gmail (Google) 注册，请点击“使用 Google 继续”登录。',
  ],
  'Tài khoản sinh viên không tồn tại hoặc đã bị khóa.': [
    'The student account does not exist or has been locked.',
    '学生账号不存在或已被锁定。',
  ],
  'Tên lớp không được để trống.': [
    'Class name is required.',
    '班级名称不能为空。',
  ],
  'Tệp không đúng cấu trúc gói H5P (thiếu h5p.json).': [
    'The file is not a valid H5P package (h5p.json is missing).',
    '文件不符合 H5P 包结构（缺少 h5p.json）。',
  ],
  'Vui lòng nhập Họ và tên.': [
    'Please enter your full name.',
    '请输入姓名。',
  ],
  'Vui lòng nhập Mã lớp (6 ký tự).': [
    'Please enter the 6-character class code.',
    '请输入 6 位班级代码。',
  ],
  'Vui lòng nhập Mã số sinh viên (MSSV).': [
    'Please enter your student ID.',
    '请输入学号。',
  ],
  'Vui lòng nhập mã lớp.': [
    'Please enter a class code.',
    '请输入班级代码。',
  ],
  'Vui lòng nhập nội dung câu hỏi / bình luận.': [
    'Please enter your question or comment.',
    '请输入问题或评论内容。',
  ],
  'Vui lòng nhập tiêu đề tài liệu / bài học.': [
    'Please enter a title for the material or lesson.',
    '请输入资料或课时标题。',
  ],
  'Vui lòng nhập tên chương / module.': [
    'Please enter a chapter or module name.',
    '请输入章节或模块名称。',
  ],
  'Vui lòng nhập tên lớp LMS / lớp ôn tập.': [
    'Please enter a name for the LMS class.',
    '请输入 LMS 班级名称。',
  ],
  'Vui lòng nhập đầy đủ Email và Mật khẩu.': [
    'Please enter both your email and password.',
    '请完整输入邮箱和密码。',
  ],
  'Vui lòng nhập đầy đủ tiêu đề và nội dung thông báo.': [
    'Please enter both a title and content for the announcement.',
    '请完整填写公告标题和内容。',
  ],
  'Vui lòng đăng nhập tài khoản Sinh viên để tiếp tục.': [
    'Please sign in with a student account to continue.',
    '请登录学生账号后继续。',
  ],
  'Lỗi tải tệp H5P lên Cloudflare R2.': [
    'Could not upload the H5P file to Cloudflare R2.',
    '上传 H5P 文件到 Cloudflare R2 失败。',
  ],
  'Tính năng tải trực tiếp file .h5p chỉ dành cho tài khoản Premium để giúp giảm tải cho website. Tài khoản miễn phí vui lòng dán link/iframe H5P.': [
    'Direct .h5p uploads are for Premium accounts only, to keep the site fast. On a free account, please paste an H5P link or iframe.',
    '为减轻网站负载，直接上传 .h5p 文件仅限 Premium 账号。免费账号请粘贴 H5P 链接或 iframe。',
  ],
  'Không tìm thấy bài làm.': [
    'Exam attempt not found.',
    '未找到答卷。',
  ],
  'Thiếu courseId hoặc nội dung câu hỏi.': [
    'Missing courseId or question content.',
    '缺少 courseId 或题目内容。',
  ],
  'Bạn chỉ được chỉnh sửa câu hỏi do tài khoản của mình tạo.': [
    'You can only edit questions created by your account.',
    '你只能编辑自己账号创建的题目。',
  ],
  'Token Google không hợp lệ hoặc đã hết hạn.': [
    'The Google token is invalid or has expired.',
    'Google 令牌无效或已过期。',
  ],
  'Không thể kết nối máy chủ xác thực Google.': [
    'Could not connect to the Google authentication server.',
    '无法连接 Google 验证服务器。',
  ],
  'Dữ liệu xác thực từ Google không hợp lệ.': [
    'The Google authentication data is invalid.',
    'Google 验证数据无效。',
  ],
  'Google Client ID không khớp với cấu hình hệ thống.': [
    'The Google Client ID does not match the system configuration.',
    'Google Client ID 与系统配置不符。',
  ],
  'Email Google chưa được xác minh.': [
    'The Google email has not been verified.',
    '该 Google 邮箱尚未验证。',
  ],
  'Phiên đăng nhập Google đã hết hạn, vui lòng thử lại.': [
    'The Google sign-in session has expired. Please try again.',
    'Google 登录会话已过期，请重试。',
  ],
  'STARTTLS handshake thất bại.': [
    'The STARTTLS handshake failed.',
    'STARTTLS 握手失败。',
  ],
  'Không tìm thấy chứng chỉ hoặc huy hiệu với mã này.': [
    'No certificate or badge was found with this code.',
    '未找到与该代码对应的证书或徽章。',
  ],
  'Địa chỉ ví không hợp lệ. Địa chỉ ví EVM bắt đầu bằng 0x và có 42 ký tự.': [
    'Invalid wallet address. An EVM wallet address starts with 0x and has 42 characters.',
    '钱包地址无效。EVM 钱包地址以 0x 开头，共 42 个字符。',
  ],
  'Tài khoản Demo không cấp được chứng chỉ. Vui lòng đăng nhập bằng tài khoản giảng viên chính thức.': [
    'A Demo account cannot issue certificates. Please sign in with an official instructor account.',
    '演示账号无法颁发证书，请使用正式教师账号登录。',
  ],
  'Chỉ quản trị viên chính mới khai báo được hợp đồng NFT.': [
    'Only the main administrator can register the NFT contract.',
    '只有主管理员才能登记 NFT 合约。',
  ],
  'Mạng hoặc địa chỉ hợp đồng không hợp lệ.': [
    'Invalid network or contract address.',
    '网络或合约地址无效。',
  ],
  'Chưa kết nối được mạng blockchain. Hãy thử lại sau ít phút.': [
    'Could not connect to the blockchain network. Please try again in a few minutes.',
    '暂时无法连接区块链网络，请几分钟后重试。',
  ],
  'Địa chỉ này không phải hợp đồng chứng chỉ của VNEconomics LMS trên mạng đã chọn.': [
    'This address is not a VNEconomics LMS certificate contract on the selected network.',
    '该地址不是所选网络上的 VNEconomics LMS 证书合约。',
  ],
  'Mã giao dịch không hợp lệ.': [
    'Invalid transaction hash.',
    '交易哈希无效。',
  ],
  'Giao dịch cấp NFT đang chờ xử lý. Hãy bấm "Đối chiếu blockchain" rồi thu hồi sau.': [
    'The NFT transaction is still pending. Click "Check blockchain" first, then revoke later.',
    'NFT 颁发交易仍在处理中。请先点击"核对区块链"，稍后再撤销。',
  ],
  'Lớp này chưa cập nhật Ngày sinh hoặc Email trong danh sách lớp. Vui lòng liên hệ giảng viên.': [
    'The class roster has no date of birth or email for this class yet. Please contact your instructor.',
    '该班级名单尚未填写出生日期或邮箱，请联系授课教师。',
  ],
};

/** Thông báo có phần thay đổi (tên, mã, chi tiết lỗi). */
export const SERVER_MESSAGE_PATTERNS: ReadonlyArray<readonly [pattern: RegExp, en: string, zh: string]> = [
  [
    /^MSSV (\S+) không có tên trong danh sách ca thi này\.$/,
    'Student ID $1 is not on the roster for this exam session.',
    '学号 $1 不在本场考试名单中。',
  ],
  [
    /^MSSV (\S+) không có tên trong danh sách sinh viên được phép thi ca này\.$/,
    'Student ID $1 is not on the list of students allowed to take this exam session.',
    '学号 $1 不在本场考试的允许参加名单中。',
  ],
  [
    /^Hành động LMS không hợp lệ: (.*)$/s,
    'Invalid LMS action: $1',
    '无效的 LMS 操作：$1',
  ],
  [
    /^Hành động không được hỗ trợ: (.*)$/s,
    'Unsupported action: $1',
    '不支持的操作：$1',
  ],
  [
    /^Không thể cập nhật rubric và chấm lại: (.*)$/s,
    'Could not update the rubric and regrade: $1',
    '无法更新评分量规并重新批改：$1',
  ],
  [
    /^Không thể tạo buổi điểm danh: (.*)$/s,
    'Could not create the check-in session: $1',
    '无法创建签到场次：$1',
  ],
  [
    /^Không tìm thấy lớp học phần với mã "(.*)"\.$/s,
    'No course class found with code "$1".',
    '未找到代码为“$1”的课程班。',
  ],
  [
    /^Không tìm thấy sinh viên\/học sinh mã "(.*)" trong danh sách lớp này\.$/s,
    'No student with ID "$1" is on this class list.',
    '该班级名单中未找到学号“$1”。',
  ],
  [
    /^Lỗi hệ thống Sổ điểm: (.*)$/s,
    'Gradebook system error: $1',
    '成绩册系统错误：$1',
  ],
  [
    /^Lỗi import câu hỏi hàng loạt: (.*)$/s,
    'Bulk question import failed: $1',
    '批量导入题目失败：$1',
  ],
  [
    /^Lỗi lưu đề thi \(DB\): (.*)$/s,
    'Could not save the exam (DB): $1',
    '保存试卷失败（数据库）：$1',
  ],
  [
    /^Lỗi máy chủ LMS: (.*)$/s,
    'LMS server error: $1',
    'LMS 服务器错误：$1',
  ],
  [
    /^Lỗi máy chủ Sổ điểm lớp: (.*)$/s,
    'Class gradebook server error: $1',
    '班级成绩册服务器错误：$1',
  ],
  [
    /^Lỗi máy chủ khi tải trang cá nhân: (.*)$/s,
    'Server error while loading the profile: $1',
    '加载个人主页时服务器出错：$1',
  ],
  [
    /^Lỗi máy chủ peer_review: (.*)$/s,
    'Peer review server error: $1',
    '互评服务器错误：$1',
  ],
  [
    /^Lỗi máy chủ thảo luận nhóm: (.*)$/s,
    'Group discussion server error: $1',
    '小组讨论服务器错误：$1',
  ],
  [
    /^Lỗi máy chủ Academy Pro: (.*)$/s,
    'Academic Pro server error: $1',
    '教学进阶套件服务器错误：$1',
  ],
  [
    /^Thông tin sinh viên không khớp với danh sách ca thi \(kiểm tra lại: .*$/s,
    'Your details do not match the session list. Please check your student ID, name and class.',
    '你的信息与考试场次名单不符，请检查学号、姓名和班级。',
  ],
  [
    /^Tải tệp thất bại \(mã lỗi (.*)\)\.$/s,
    'File upload failed (error code $1).',
    '文件上传失败（错误代码 $1）。',
  ],
  [
    /^Đã quá thời gian cho phép vào thi muộn \((.*) phút\)\. .*$/s,
    'The late entry window ($1 minutes) has passed. Please contact the proctor.',
    '已超过允许迟到入场的时间（$1 分钟），请联系监考人员。',
  ],
  [
    /^Không tìm thấy MSSV (.*) trong danh sách lớp học phần này\.$/s,
    'Student ID $1 is not on this course class list.',
    '该课程班名单中未找到学号 $1。',
  ],
  [
    /^Thiết bị này đã được dùng để điểm danh cho sinh viên (.*)\. Mỗi điện thoại .*$/s,
    'This device has already checked in student $1. Each phone can check in only 1 student.',
    '该设备已为学生 $1 签到。每部手机只能为 1 名学生签到。',
  ],
  [
    /^Trình duyệt này đã gửi Email thử nghiệm trong ngày hôm nay \((.*)\)\. .*$/s,
    'This browser has already sent a test email today ($1). Demo mode allows 1 per day per browser to prevent spam.',
    '该浏览器今天已发送过测试邮件（$1）。为防止滥用，演示模式每个浏览器每天限发 1 次。',
  ],
  [
    /^Câu hỏi "(.*)" cần ít nhất 2 lựa chọn\.$/s,
    'Question "$1" needs at least 2 options.',
    '题目“$1”至少需要 2 个选项。',
  ],
  [
    /^Câu hỏi thang đo "(.*)" cần ít nhất 1 phát biểu\.$/s,
    'Scale question "$1" needs at least 1 statement.',
    '量表题“$1”至少需要 1 条陈述。',
  ],
  [
    /^Lỗi kết nối Cloudflare R2: (.*)$/s,
    'Cloudflare R2 connection error: $1',
    'Cloudflare R2 连接错误：$1',
  ],
  [
    /^Cloudflare R2 từ chối tải tệp \(HTTP (.*)\)\.$/s,
    'Cloudflare R2 rejected the upload (HTTP $1).',
    'Cloudflare R2 拒绝了上传（HTTP $1）。',
  ],
];

const VIETNAMESE_RE = /[ăâđêôơưàảãáạằẳẵắặầẩẫấậèẻẽéẹềểễếệìỉĩíịòỏõóọồổỗốộờởỡớợùủũúụừửữứựỳỷỹýỵ]/i;

const GENERIC: readonly [en: string, zh: string] = [
  'The server could not complete this request. Please check and try again.',
  '服务器无法完成该请求，请检查后重试。',
];

export function translateServerMessage(message: string, lang: 'en' | 'zh'): string {
  const idx = lang === 'en' ? 0 : 1;
  const clean = message.trim();
  const exact = SERVER_MESSAGES[clean];
  if (exact) return exact[idx];
  for (const [pattern, en, zh] of SERVER_MESSAGE_PATTERNS) {
    if (pattern.test(clean)) {
      return clean.replace(pattern, lang === 'en' ? en : zh);
    }
  }
  return VIETNAMESE_RE.test(clean) ? GENERIC[idx] : message;
}
