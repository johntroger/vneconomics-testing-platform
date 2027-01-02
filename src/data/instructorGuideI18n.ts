import { tx } from '../i18n/i18nService.ts';
import type {
  AdminTabGuideSpec,
  AdminTabId,
  GuideReleaseNote,
  StandaloneToolLink,
} from './adminGuideRegistry.ts';

interface GuideTabI18nEntry {
  title: { en: string; zh: string };
  frequency: { en: string; zh: string };
  summary: { en: string; zh: string };
  actions: { en: string[]; zh: string[] };
  exampleTitle: { en: string; zh: string };
  exampleLines: { en: string[]; zh: string[] };
  tip?: { en: string; zh: string };
  warning?: { en: string; zh: string };
}

const ADMIN_TAB_CONTENT_I18N: Record<AdminTabId, GuideTabI18nEntry> = {
  COURSES: {
    title: {
      en: 'Create Course Name & Code',
      zh: '创建课程代码与课程名称',
    },
    frequency: {
      en: 'Once at the start of the semester',
      zh: '每学期初创建一次即可',
    },
    summary: {
      en: 'Each course only needs to be created once. Its question bank and exams stay organized here so you can reuse them across future semesters.',
      zh: '每门课程只需创建一次。该课程的题库与试卷都会统一归档于此，方便后续多个学期直接复用。',
    },
    actions: {
      en: [
        'Click the "1. Courses" tab in the top navigation bar.',
        'Click "+ Add New Course".',
        'Enter a short uppercase Course Code and the full Course Name.',
        'Click "Save / Create Course". Your course will now appear in the top course selector.',
      ],
      zh: [
        '点击顶部导航栏中的“1. 课程管理”标签页。',
        '点击“+ 新增课程”按钮。',
        '输入简短大写的课程代码和完整的课程名称。',
        '点击“保存 / 创建课程”，该课程随即会显示在页面顶部的课程选择栏中。',
      ],
    },
    exampleTitle: {
      en: 'Example — Microeconomics Course',
      zh: '示例 — 微观经济学课程',
    },
    exampleLines: {
      en: [
        '• Course Code: ECO101',
        '• Course Name: Microeconomics',
        '→ After saving, the top selector displays: "ECO101 — Microeconomics".',
      ],
      zh: [
        '• 课程代码：ECO101',
        '• 课程名称：微观经济学',
        '→ 保存后，顶部下拉框将显示：“ECO101 — 微观经济学”。',
      ],
    },
  },
  BANK: {
    title: {
      en: 'Import Questions via Excel (or Paste / Type Directly)',
      zh: '通过 Excel 导入题目（或直接粘贴 / 手动录入）',
    },
    frequency: {
      en: 'Build once, reuse across semesters',
      zh: '一次录入，多学期循环使用',
    },
    summary: {
      en: 'Supports 6 question formats: Single Choice, Multi-Select, True/False, Fill-in-the-Blank (___), Parameterized Numerical ({a}), and Short Essay. Use the AI Assistant to generate questions quickly, download the Excel template for bulk import, or paste rows straight from Excel.',
      zh: '支持 6 种题型：单选题、多选题、判断题、填空题 (___)、动态参数数值计算题 ({a}) 和简答题。您可使用 AI 助手快速出题、下载 Excel 模板批量导入，或直接从表格粘贴内容。',
    },
    actions: {
      en: [
        'Click "2. Question Bank" (double-check that your target course is selected above).',
        'Click "AI Assistant" to enter a topic or syllabus excerpt so AI generates Easy/Medium/Hard questions, or click "Import Excel" for batch upload.',
        'If using Excel: download the sample template (.xlsx), fill in your questions, and upload it (or copy-paste directly from Excel / Google Sheets).',
        'Review the imported questions grouped by Chapter before moving to Tab 3 to build an exam.',
      ],
      zh: [
        '点击“2. 题库管理”标签页（先确认上方已选中对应课程）。',
        '点击“AI 助手”，输入教学主题或大纲即可按易—中—难等级自动出题；或点击“导入 Excel”批量上传。',
        '若用 Excel 录入：下载标准模板 (.xlsx)，填好题目后上传（也可直接从 Excel / Google Sheets 复制粘贴）。',
        '按章节核对刚导入的题目列表无误后，再前往第 3 标签页组卷。',
      ],
    },
    exampleTitle: {
      en: 'Example — 3 Sample Rows in the Excel Template',
      zh: '示例 — Excel 模板中的 3 行题目样例',
    },
    exampleLines: {
      en: [
        '• Row 1: Chapter 1: Overview | SINGLE_CHOICE | What is scarcity? | A: Limited resources | ... | Answer: A',
        '• Row 2: Chapter 2: Supply & Demand | SINGLE_CHOICE | When price rises, quantity demanded will: | A: Decrease | ... | Answer: A',
        '• Row 3 (Blank): Chapter 2: Supply & Demand | FILL_IN_BLANK | Equilibrium occurs where supply ___ demand. | Answer: equals',
      ],
      zh: [
        '• 第 1 行：第 1 章 总论 | SINGLE_CHOICE | 什么是稀缺性规律？ | A: 资源有限 | ... | 答案: A',
        '• 第 2 行：第 2 章 供求关系 | SINGLE_CHOICE | 当价格上升时，需求量会： | A: 下降 | ... | 答案: A',
        '• 第 3 行（填空）：第 2 章 供求关系 | FILL_IN_BLANK | 均衡点即供给 ___ 需求的位置。 | 答案: 等于',
      ],
    },
    tip: {
      en: 'For Fill-in-the-Blank questions (FILL_IN_BLANK), simply type three or more underscores (___) wherever students should enter their answer.',
      zh: '对于填空题 (FILL_IN_BLANK)，只需在需要学生作答的位置输入三个及以上下划线 (___) 即可。',
    },
  },
  EXAMS: {
    title: {
      en: 'Configure Chapter Matrix, Timing & Security',
      zh: '设置章节抽题矩阵、考试时长与防作弊安全',
    },
    frequency: {
      en: 'Once per exam or quiz',
      zh: '每次测验或考试配置一次',
    },
    summary: {
      en: 'Automatically draws random questions per Chapter according to your matrix so every student receives a unique variant. Also supports "Duplicate Exam", multi-version "Export Paper Exam (.docx)" with OMR bubble sheets, and "Scan OMR Sheets (Camera)".',
      zh: '系统按您设定的各章节题量从题库随机抽题，实现一人一卷差异化组卷。还支持“复制试卷”、“导出多套纸质试卷 (.docx)”（附带 OMR 答题卡）以及“摄像头扫描阅卷 (OMR)”。',
    },
    actions: {
      en: [
        'Click "3. Exam Builder" → "+ Create New Exam" (or use "Export Paper Exam (.docx)" if running a paper test graded via "Scan OMR Sheets (Camera)").',
        'Name your exam (e.g., Midterm Exam — Microeconomics). A 6-digit Room PIN is generated automatically and can be customized.',
        'In the Chapter Matrix, set how many questions to draw from each chapter (with optional Easy / Medium / Hard breakdown).',
        'Pick one of 3 one-tap presets ("Standard Quiz", "Strict Exam", or "Practice Mode"), adjust duration & OPEN status. Only expand "Advanced Security & Shuffling" when scheduling open/close windows or late-entry locks.',
        'REQUIRED: Verify the sync indicator at the bottom or click "Save Session Config" to persist settings to the server.',
      ],
      zh: [
        '点击“3. 试卷生成” → “新建试卷”（若开展纸质考试并用摄像头批改，可使用“导出纸质试卷 (.docx)”）。',
        '填写试卷名称（如：微观经济学期中测验）。系统会自动生成 6 位房间 PIN 码（也可自行修改）。',
        '在“章节矩阵”表格中填写每章抽取的题数（也可细分为易/中/难比例）。',
        '一键选择 3 种预设模式之一（“标准测验”、“严格监考”或“复习练习”），设定时长与开启状态。仅在需要定时开放或限制迟到入场时再展开“高级防作弊与乱序设置”。',
        '必填确认：留意底部同步状态栏，或点击“保存场次配置”按钮，确保修改已保存至服务器。',
      ],
    },
    exampleTitle: {
      en: 'Example — 15-Minute Quiz with 10 Questions',
      zh: '示例 — 15 分钟随堂小测（共 10 题）',
    },
    exampleLines: {
      en: [
        '• Chapter 1: Overview → draw 5 questions',
        '• Chapter 2: Supply & Demand → draw 5 questions',
        '• Duration: 15 minutes | Max tab switches: 3 | Max away time: 30 seconds.',
      ],
      zh: [
        '• 第 1 章 总论 → 抽取 5 题',
        '• 第 2 章 供求关系 → 抽取 5 题',
        '• 考试时长：15 分钟 | 最多切屏次数：3 次 | 累计离开上限：30 秒。',
      ],
    },
    warning: {
      en: 'Common oversight: After changing minutes, Room PIN, or anti-cheat settings in Tab 3, always click "Save Session Config" at the bottom so changes take effect!',
      zh: '最易遗漏：在 Tab 3 修改考试时长、PIN 码或防作弊参数后，务必点击底部的“保存场次配置”，修改才会真正生效！',
    },
  },
  LIVE: {
    title: {
      en: 'Open Class Sessions with Separate PINs & Live Proctoring',
      zh: '按班级开设独立 PIN 码考场与实时监考',
    },
    frequency: {
      en: 'During each exam session',
      zh: '每场考试开考时使用',
    },
    summary: {
      en: 'Teaching multiple sections of the same course? Keep 1 master Exam and open separate Sessions (Monday class, Wednesday class...). Each session has its own 6-digit PIN, live student roster, and gradebook.',
      zh: '同一门课带多个教学班？保留 1 份主试卷即可为不同班级开设独立考场（如周一班、周三班……）。每个考场拥有独立的 6 位 PIN 码、实时考生名单和成绩记录。',
    },
    actions: {
      en: [
        'Click "4. Live Proctoring".',
        'Click "+ Create New Session" and name your class section (e.g., Midterm — Monday Section). The system creates an active 6-digit PIN in OPEN state.',
        'Click "Project PIN & QR" to display the 6-digit PIN + QR code on the classroom projector so students can join immediately.',
        'Monitor student progress live. If Wi-Fi drops for the class, use "Unlock All" or "+2m / +5m All". Afterward, click "Proctoring Report (A4)" to print absent records.',
      ],
      zh: [
        '点击“4. 实时监考”标签页。',
        '点击“+ 新建考试场次”，命名班级场次（如：期中考试 — 周一班），系统将立即生成处于“OPEN”状态的 6 位 PIN 码。',
        '点击“投屏展示 PIN 与二维码”，将大号 PIN 码和二维码投影到教室屏幕，方便全班扫码入场。',
        '实时查看作答进度。若教室网络波动导致多人锁屏，可使用“全部解锁”或“全员加时 +2分/+5分”。考后可打印《A4 监考报告》留档签字。',
      ],
    },
    exampleTitle: {
      en: 'Example — Two Class Sections Sharing One Master Exam',
      zh: '示例 — 两个教学班共用同一份主试卷',
    },
    exampleLines: {
      en: [
        '• Monday Morning: Click "+ Create New Session" → name "Midterm — Mon Section" → PIN 550123.',
        '• Wednesday Afternoon: Click "+ Create New Session" → name "Midterm — Wed Section" → PIN 778456.',
        '• Deleting a test session with the Trash icon leaves your master Exam in Tab 3 untouched!',
      ],
      zh: [
        '• 周一上午班：点击“+ 新建场次” → 命名为“期中 — 周一班” → 获得 PIN 550123。',
        '• 周三下午班：点击“+ 新建场次” → 命名为“期中 — 周三班” → 获得 PIN 778456。',
        '• 若误建测试场次：点击场次旁的垃圾桶图标删除即可 — Tab 3 中的主试卷不会受到任何影响！',
      ],
    },
    tip: {
      en: 'When mobile students dismiss their on-screen keyboard to read a question, the anti-cheat system ignores that resize automatically so no false warning is triggered.',
      zh: '学生在手机上收起键盘以查看题干时，系统会自动过滤此次视口变化，不会误报切屏违规。',
    },
  },
  ANALYTICS_ESSAY: {
    title: {
      en: 'Item Analysis, Essay Grading & Excel Export',
      zh: '逐题正误分析、主观题批改与导出 Excel',
    },
    frequency: {
      en: 'Right after each exam ends',
      zh: '每场考试结束后查看',
    },
    summary: {
      en: 'Inspect score distributions across the class, check chapter/CLO mastery, inspect every student’s answer matrix, grade essays, and download Excel workbooks.',
      zh: '查看全班分数分布图表、各章节掌握度、每位学生的逐题作答矩阵，复核主观简答题并导出 Excel 报表。',
    },
    actions: {
      en: [
        'Click "5. Analytics & Essays".',
        'Select the target Exam Session from the top bar.',
        'Review the score distribution chart, per-student question matrix, and Question Quality report (if an item flags red for a possible key error, click "Fix & Regrade" to update the whole class).',
        'Click "Export Excel (.xlsx)" to download results, or email the report directly to your instructor inbox.',
      ],
      zh: [
        '点击“5. 统计与批改”标签页。',
        '在顶部栏选择需要分析的考试场次。',
        '浏览成绩分布直方图、逐题作答正误表及题目质量分析（若某题标红提示答案可能有误，点击“修改并重判”即可全班自动重新算分）。',
        '点击“导出 Excel (.xlsx)”下载本地文件，或将成绩报告直接发送至教师邮箱。',
      ],
    },
    exampleTitle: {
      en: 'Example — Worksheets Inside the Exported Excel File',
      zh: '示例 — 导出的 Excel 文件包含内容',
    },
    exampleLines: {
      en: [
        '• Summary Sheet: Student ID, Full Name, Class, Total Score, Submission Time, Violation Count.',
        '• Question Detail Sheet: Per-question breakdown showing which students answered each item right or wrong.',
      ],
      zh: [
        '• 场次汇总工作表：学号、姓名、班级、总分、交卷时间、违规次数。',
        '• 逐题明细工作表：记录每位学生每道题的正误状态，便于教师精准讲评。',
      ],
    },
  },
  EMAILS: {
    title: {
      en: 'Audit Score & Report Email Delivery Logs',
      zh: '核查成绩通知与报告邮件发送记录',
    },
    frequency: {
      en: 'Check whenever delivery verification is needed',
      zh: '需要核对邮件投递状态时查看',
    },
    summary: {
      en: 'Track every score report email sent to students and Excel summary emails sent to instructors (delivery status, timestamps, and recipient addresses).',
      zh: '追踪发送给学生的成绩回执邮件与发送给教师的 Excel 汇总邮件（投递状态、发送时间、收件地址）。',
    },
    actions: {
      en: [
        'Click "6. Email Logs".',
        'Inspect recent automated emails triggered when students submit exams or when you send a session report.',
        'To test inbox deliverability right away, click the Send Test Email button inside this panel.',
      ],
      zh: [
        '点击“6. 邮件日志”标签页。',
        '查看学生交卷后自动触发的成绩邮件或教师手动发送的场次报告记录。',
        '如需测试邮箱能否正常收信，可直接在本界面点击“发送测试邮件”进行验证。',
      ],
    },
    exampleTitle: {
      en: 'Example — When a Student Reports Not Receiving Their Score Email',
      zh: '示例 — 当学生反馈未收到成绩邮件时',
    },
    exampleLines: {
      en: [
        '• Open Tab "6. Email Logs" and search by student name or email address.',
        '• Verify whether the student mistyped their email (e.g., @gmai.com instead of @gmail.com) or if the delivered email landed in Promotions / Spam.',
      ],
      zh: [
        '• 打开“6. 邮件日志”，搜索学生姓名或邮箱地址。',
        '• 检查学生是否拼错邮箱后缀（如把 @gmail.com 输成 @gmai.com），或邮件已成功送达但被归类至垃圾邮件/广告箱。',
      ],
    },
  },
  LIVE_GAME: {
    title: {
      en: '4-in-1 Classroom Engagement Hub (Kahoot, Minigames, Quick Poll & Class Points)',
      zh: '四合一课堂互动中心（Kahoot 竞赛、课堂小游戏、即时投票与班级积分册）',
    },
    frequency: {
      en: 'During review sessions & class energizers',
      zh: '课堂复习或活跃气氛时使用',
    },
    summary: {
      en: 'Includes 4 specialized tools: (1) Kahoot Live Arena (/kahoot), (2) Name Picker, Team Builder & Folk Minigames (/minigame), (3) Mentimeter-style Quick Poll Studio (/poll, /vote), and (4) persistent Class Gradebook Points accumulated all semester.',
      zh: '整合 4 大互动模块：(1) Kahoot 实时竞赛场 (/kahoot)，(2) 随机点名、分组与民俗小游戏 (/minigame)，(3) 类似 Mentimeter 的 Quick Poll 即时调查 (/poll, /vote)，以及 (4) 贯通整学期的固定班级平时分积分册。',
    },
    actions: {
      en: [
        'Subtab 1 — Kahoot Live Arena: Edit in 4 colorful cards, click "Quick Paste (Word / AI)", "Import Excel", or "Pick from Bank" → choose Solo/Team mode → click "Open Kahoot Room" to project PIN & QR for /play.',
        'Subtab 2 — Picker & Minigames: Select a Fixed Class (to auto-award points) then spin the wheel, draw names, split teams, or launch folk minigames.',
        'Subtab 3 — Quick Poll Studio: Build interactive slides (Multiple Choice, Word Cloud, Scales, Ranking, Open Ended) and present live for QR scanning at /vote.',
        'Subtab 4 — Class Points Ledger: Manage fixed class rosters, add/deduct participation points, and sync automatically to Tab 9 (Gradebook).',
      ],
      zh: [
        '子项 1 — Kahoot 实时竞赛：直接在四色卡片编辑题目，点击“快速粘贴 (Word / AI)”、“导入 Excel”或“从题库选题” → 选择个人/团队模式 → 开启竞赛并投影 PIN 与二维码供学生访问 /play。',
        '子项 2 — 随机点名与小游戏：选择固定班级（即可自动加分）后进行转盘点名、随机分组或开启校园/民俗趣味小游戏。',
        '子项 3 — Quick Poll 工作室：制作单选、词云、量表、排序或开放问答幻灯片，大屏展示供全班访问 /vote 扫码投票。',
        '子项 4 — 班级积分册：管理固定班名单、记录发言加扣分，并自动同步至第 9 栏综合成绩册。',
      ],
    },
    exampleTitle: {
      en: 'Example — 10-Minute End-of-Class Review for Microeconomics',
      zh: '示例 — 微观经济学课末 10 分钟趣味复习',
    },
    exampleLines: {
      en: [
        '• Quick-paste 10 questions from Word into Kahoot Studio (or filter Chapter 2 from Question Bank) → click "Open Kahoot Room".',
        '• Students open /play on their phones and enter the 6-digit PIN (with 50:50 lifeline & streak saver) → afterward award bonus points to the Top 5 directly into the Class Gradebook.',
      ],
      zh: [
        '• 从 Word 快速粘贴 10 道题目到 Kahoot 工作室（或从题库筛选第 2 章题目） → 点击“开启 Kahoot 房间”。',
        '• 全班用手机访问 /play 输入 6 位 PIN 码参赛（含 50:50 与连胜保护道具） → 赛后一键为前 5 名发放平时奖励积分。',
      ],
    },
  },
  ATTENDANCE: {
    title: {
      en: 'QR Code Classroom Attendance with Device & GPS Verification',
      zh: '二维码课堂考勤（含设备防代签与 GPS 定位校验）',
    },
    frequency: {
      en: 'At the start of each lecture',
      zh: '每堂课开始时使用',
    },
    summary: {
      en: 'Upload your university Excel roster, open an attendance session with Rotating QR + Passcode, automatically check device fingerprints & GPS location against proxy check-ins, mark excused/unexcused absences, and export clean Excel sheets.',
      zh: '上传学校导出的学生名单 Excel，创建带动态二维码与口令的考勤场次，自动识别设备指纹及 GPS 位置防止代签，课后一键核对病事假/旷课并导出规范 Excel 表。',
    },
    actions: {
      en: [
        'Click "8. QR Attendance" → choose "Create Class / Import Student Excel" and upload your roster (.xlsx).',
        'Click "+ Create Attendance Session", set a Passcode and toggle Rotating QR if needed → project the QR code on screen.',
        'Students scan the QR to open /attend, enter their Student ID & Passcode, and grant GPS permission.',
        'At the end of class, mark "Excused" / "Unexcused", add notes, click "Save Changes", and click "Export Excel".',
      ],
      zh: [
        '点击“8. 扫码考勤” → 选择“创建班级 / 导入学生名单 Excel”并上传表格 (.xlsx)。',
        '点击“+ 新建考勤场次”，设置课堂口令并按需开启防截屏动态二维码 → 投屏展示二维码。',
        '学生扫码进入 /attend 页面，输入学号、口令并授权 GPS 定位完成签到。',
        '下课前勾选“请假/旷课”及备注原因，点击“保存修改”和“导出 Excel”。',
      ],
    },
    exampleTitle: {
      en: 'Example — Taking Attendance for E-Marketing (72 Students)',
      zh: '示例 — 电子营销课程 72 人大班考勤',
    },
    exampleLines: {
      en: [
        '• Upload your academic portal Excel roster → the system auto-fills course code, term, and all 72 students.',
        '• Open the check-in session, announce the Passcode → afterward export the formatted attendance sheet or full-semester summary.',
      ],
      zh: [
        '• 上传教务系统名单表格 → 系统自动识别课程名、学期及 72 名学生信息。',
        '• 开启签到并口头告知口令 → 课后一键导出完全符合教务格式的考勤表或整学期汇总表。',
      ],
    },
  },
  GRADEBOOK: {
    title: {
      en: 'Unified Course Gradebook & Student Lookup Portal (/tra-cuu)',
      zh: '课程综合成绩册与学生自助查询入口 (/tra-cuu)',
    },
    frequency: {
      en: 'Mid-semester & end of term',
      zh: '学期中各考核节点或期末汇总时使用',
    },
    summary: {
      en: 'Automatically aggregates QR Attendance, Minigame class points, and Exam scores using customizable weighting formulas, flags exam-bar risk (>20% absence), and exports university-ready Excel workbooks.',
      zh: '自动汇聚 QR 考勤、课堂小游戏加分与线上考试成绩，按自定义权重计算平时及总评成绩，自动标红缺勤超限（>20%）禁考预警，并支持导出标准 Excel。',
    },
    actions: {
      en: [
        'Select the target Class Section in the top-right dropdown.',
        'Open "Formula & Weights" to link Midterm / Final exams, set attendance weight, Minigame cap, and absence bar threshold (>20%).',
        'Click "Save Class Formula", filter Eligible vs. Barred students, or click "Export Excel (.xlsx)".',
        'Share "/tra-cuu?class=..." so students can look up their scores and chapter mastery independently.',
      ],
      zh: [
        '在页面右上角选择需要汇总的教学班级。',
        '展开“权重公式设置”，关联期中/期末考试、设置考勤权重、小游戏加分换算上限及缺勤禁考阈值（>20%）。',
        '点击“保存本班公式”，按“合格 / 禁考预警”筛选名单，或点击“导出 Excel (.xlsx)”。',
        '分享链接“/tra-cuu?class=...”，学生即可自助查询各科平时分与章节掌握度。',
      ],
    },
    exampleTitle: {
      en: 'Example — ECO101 Course Gradebook',
      zh: '示例 — ECO101 课程成绩册',
    },
    exampleLines: {
      en: [
        '• Formula: Attendance 10% + Midterm 30% + Final 60%, plus up to +2 bonus points from Minigames.',
        '• Students absent for more than 20% of sessions automatically display a red EXAM BAR badge.',
      ],
      zh: [
        '• 权重配置：考勤 10% + 期中 30% + 期末 60%，课堂互动最高额外加 2 分。',
        '• 缺勤超过总课时 20% 的学生会自动触发红色“禁止考试”警示标签。',
      ],
    },
  },
  PEER_REVIEW: {
    title: {
      en: 'Live Group Presentation Grading & Peer Evaluation (/peer)',
      zh: '课堂小组汇报现场评分与匿名互评 (/peer)',
    },
    frequency: {
      en: 'During classroom group presentations',
      zh: '课堂小组展示与汇报环节使用',
    },
    summary: {
      en: 'Combines the Instructor Rubric score with the Class Median score (automatically trimming outlier votes) and calculates fair individual grades from anonymous intra-team contribution percentages.',
      zh: '将教师 Rubric 评分与全班中位数评分（自动剔除极端高/低异常值）有机结合，并根据组内匿名贡献度百分比精准换算为个人最终得分。',
    },
    actions: {
      en: [
        'Click "Create Presentation Session", link a Class Section, and add teams with their member rosters.',
        'Project the PIN / QR code for "/peer" so classmates can grade presenting groups and submit live Q&A questions.',
        'Enter your Instructor Rubric scores, review adjusted individual scores, and click "Push Individual Scores to Gradebook".',
      ],
      zh: [
        '点击“新建汇报场次”，关联对应教学班级，并添加汇报小组及成员名单。',
        '投影展示“/peer”页面的 PIN 码与二维码，让全班同学为汇报小组打分并实时发送提问弹幕。',
        '录入教师 Rubric 评分，核对按贡献度折算后的个人成绩，点击“推送个人得分至成绩册”。',
      ],
    },
    exampleTitle: {
      en: 'Example — Microeconomics Group Project Presentation',
      zh: '示例 — 微观经济学课程小组课题展示',
    },
    exampleLines: {
      en: [
        '• Blend: 70% Instructor Score + 30% Class Median (top/bottom 10% outliers automatically trimmed).',
        '• A member contributing 35% in a 4-person team receives a fair bonus multiplier compared with a 15% contributor.',
      ],
      zh: [
        '• 计分比例：教师评分占 70% + 全班互评中位数占 30%（自动剔除前/后 10% 异常评分）。',
        '• 4 人小组中贡献度达 35% 的成员，其个人最终得分会显著高于贡献度仅 15% 的组员。',
      ],
    },
  },
  GROUP_DISCUSSION: {
    title: {
      en: 'Interactive Padlet-Style Discussion Board (/thao-luan-nhom)',
      zh: '类似 Padlet 的互动小组讨论白板 (/thao-luan-nhom)',
    },
    frequency: {
      en: 'For case debates, brainstorming, or group workshops',
      zh: '案例研讨、头脑风暴或小组协作时使用',
    },
    summary: {
      en: 'Real-time digital pinboard with 4 flexible layouts (Team Columns, Masonry Wall, Stream Feed, 2D Connector Canvas), supporting KaTeX math, WebP image compression, hand-drawn sketches, likes, replies, post moderation, anonymous presenter mode, and 1-click Class Points sync.',
      zh: '支持 4 种灵活布局（分组栏、瀑布墙、信息流、2D 连线画布）的在线协作白板，集成 KaTeX 公式、WebP 图片压缩、手绘涂鸦、点赞、互动评论、先审后显、大屏匿名及一键发放课堂积分。',
    },
    actions: {
      en: [
        'Click "11. Discussions" (or open "/thao-luan-nhom" directly) and choose 1 of 5 classroom templates (4–8 Teams, Pros–Cons–Solutions, K–W–L, Idea Wall, 2D Diagram).',
        'Click "Show QR & PIN" so students scan the QR or enter the 6-digit PIN at "/thao-luan-nhom" to post cards under their team column.',
        'Use the Presenter toolbar to enable post moderation, hide student names on the projector, and star/grade standout posts.',
        'Afterward, click "Points & Excel" to push participation bonus points to the Class Gradebook (Tab 7 & Tab 9) or export an Excel report.',
      ],
      zh: [
        '点击“11. 小组讨论”（或直接访问“/thao-luan-nhom”），选择 5 种课堂预设模板之一（4–8 组分组讨论、优缺点与对策、K-W-L、创意墙、2D 导图）。',
        '点击“展示二维码与 PIN”，全班即可访问“/thao-luan-nhom”输入 6 位 PIN 码并在本组栏目下发布图文卡片。',
        '使用教师控制栏开启先审后发、投影匿名隐藏学生姓名，以及为优质观点标星/现场打分。',
        '课末点击“积分与导出”一键将发言奖励记入班级积分册（Tab 7 与 Tab 9）或下载 Excel 汇总表。',
      ],
    },
    exampleTitle: {
      en: 'Example — 10-Minute Carbon Tax Case Debate',
      zh: '示例 — 10 分钟“碳税政策”案例研讨',
    },
    exampleLines: {
      en: [
        '• Select the "Team Columns" template and project the 6-digit PIN & QR code onto the main screen.',
        '• Four teams post arguments with hand-drawn supply–demand graphs; peer teams reply with critiques and heart reactions.',
        '• Star the strongest arguments and push bonus points into the Class Gradebook in one click.',
      ],
      zh: [
        '• 选择“分组栏”模板，将 6 位 PIN 码及二维码投屏到教室主屏幕。',
        '• 4 个小组各自张贴论点并附上手绘供求曲线图；其他小组可点赞并发表质询回复。',
        '• 教师为精彩卡片点亮星标，并一键将加分同步至班级积分册。',
      ],
    },
  },
  LMS: {
    title: {
      en: 'Learning Materials & Review Classes (LMS) — /lms Portal',
      zh: '教学资料与复习班管理系统 (LMS) — /lms 门户',
    },
    frequency: {
      en: 'Throughout the semester & before exams',
      zh: '贯穿整个学期及考前复习阶段',
    },
    summary: {
      en: 'Combines Canvas-style modular curriculum and progress tracking, Google Classroom 6-character Join Codes and announcements, and Khan Academy mastery practice quizzes, flashcards, and personal wrong-answer notebooks. Includes VNE Points, NFT certificates/badges (verified at /verify), and a catalog of 25 free trilingual Open Courses at /lms.',
      zh: '融合 Canvas 模块化课程与进度追踪、Google Classroom 6 位加入码与公告，以及掌握式练习测验、记忆闪卡与个人错题本。集成 VNE Points 积分、NFT 证书/徽章（可在 /verify 公开核验）以及 /lms 上的 25 门免费三语公开课。',
    },
    actions: {
      en: [
        'Click "12. LMS" and select "Create New LMS Class", set the class title, cover theme, and enrollment mode.',
        'Click "Project QR & Code" so students scan to join at /lms using their own student account (Email/Password or Google).',
        'Inside "Modules & Materials", add chapters and click "+ Add Item" to attach document links (Drive/OneDrive/PDF — no direct server upload), write KaTeX lessons with optional embedded YouTube videos, or import Practice Quizzes and Flashcards from Tab 2 in 1 click.',
        'Track per-student progress, reply to lesson Q&A, and click "Export Progress (.xlsx)" anytime.',
        'Open the class "NFT Certificates" tab to approve eligible students, click "Issue", and optionally mint the NFT credential directly to their wallet for public verification at /verify.',
      ],
      zh: [
        '点击“12. LMS”，选择“新建 LMS 复习班”，设置班级标题、封面主题及加入方式。',
        '点击“投影二维码”，学生即可扫码进入 /lms 并使用学生账号（邮箱或 Google）登录加入。',
        '在“章节与资料”中添加模块，点击“+ 添加内容”附加资料链接（Google Drive/OneDrive/PDF — 不支持直接上传文件到服务器）、编写可嵌入 YouTube 视频的公式讲义，或从题库一键导入测验与闪卡。',
        '实时查看学生学习进度、回复课程答疑，并一键导出 Excel 进度表。',
        '打开班级的“NFT 证书”标签页，审核符合条件的学生并点击“颁发”，还可一键将 NFT 证书发送至学生钱包，并在 /verify 公开核验。',
      ],
    },
    exampleTitle: {
      en: 'Example — Microeconomics Midterm Review Class',
      zh: '示例 — 微观经济学期中复习班',
    },
    exampleLines: {
      en: [
        '• Module 1: Study Guide PDF + 15-min lecture video + 10 key-concept flashcards.',
        '• Module 2: 20-question practice quiz imported from Tab 2 Question Bank (missed items auto-saved to each student notebook).',
        '• Students sign in at /lms, enter the 6-char Join Code, and review anytime on phone or laptop.',
      ],
      zh: [
        '• 模块 1：复习提纲 PDF + 15 分钟讲解视频 + 10 张核心概念闪卡。',
        '• 模块 2：从标签页 2 题库导入 20 道练习题（答错题目自动进入学生错题本）。',
        '• 学生登录 /lms 并输入 6 位加入码，即可随时在手机或电脑上复习。',
      ],
    },
    tip: {
      en: 'Student accounts on /lms are completely separate from Instructor /admin auth, so you can preview "Student View" safely without logging out.',
      zh: '/lms 学生账号与 /admin 教师账号完全独立，教师可安心点击“学生视角”预览而不会退出后台登录。',
    },
  },
  ACADEMY_PRO: {
    title: {
      en: 'Academic Pro Suite — 5 International Modules (Dropdown Menu)',
      zh: '教学进阶套件 — 5 大国际标准模块（下拉菜单）',
    },
    frequency: {
      en: 'Throughout the semester & end-of-term accreditation',
      zh: '贯穿整个学期及期末教学认证评估',
    },
    summary: {
      en: 'Consolidates 5 international-grade academic modules under a single compact dropdown tab: (13.1) Edpuzzle-style Interactive Video Studio, (13.2) FSRS-5 Spaced Repetition & Post-Exam Remediation, (13.3) AACSB/AUN-QA v4.0 OBE CLO-PLO Hub with .docx export, (13.4) 60-Second Exit Tickets & Explainable Early-Warning Radar, and (13.5) Calibrated Double-Blind Peer Review & Client-Side APA 7 Coach.',
      zh: '将 5 大国际标准教学进阶模块整合于单一紧凑下拉标签页中：(13.1) 互动教学视频工作室、(13.2) FSRS-5 间隔记忆与考后补弱、(13.3) AACSB/AUN-QA v4.0 OBE 成果认证与 .docx 导出、(13.4) 课后 60 秒反馈卡与可解释预警雷达，以及 (13.5) 校准双盲互评与本地 APA 7 引用校验器。',
    },
    actions: {
      en: [
        'Click "13. Academic Pro" at the right end of the navigation bar to open the 5-module dropdown menu.',
        'Open "13.1 Interactive Video Studio" to insert Question Bank checkpoints onto LMS YouTube timelines with skip prevention.',
        'Open "13.3 OBE Accreditation" to compute Direct + Indirect CLO-PLO attainment and export an AUN-QA v4.0 report (.docx) in 1 click.',
        'Use "13.4 Exit Ticket & Early-Warning" to review muddiest points and queue supportive nudge emails, or "13.5 Calibrated Peer & APA 7" to review Grading Power and run local APA 7 checks.',
      ],
      zh: [
        '点击导航栏右侧的“13. 教学进阶”按钮，打开包含 5 个子模块的下拉菜单。',
        '打开“13.1 互动教学视频”，为 LMS 中的 YouTube 课程插入题库时间轴节点并开启防快进。',
        '打开“13.3 OBE 成果认证”，汇总直接与间接 CLO-PLO 达成度并一键导出 AUN-QA v4.0 (.docx) 报告。',
        '使用“13.4 课后反馈与学业预警”查看高频困惑点并批量发送关怀邮件，或打开“13.5 校准互评与 APA 7”查看评阅权重与规范校验。',
      ],
    },
    exampleTitle: {
      en: 'Example — Closing the AUN-QA Teaching & Assessment Loop',
      zh: '示例 — 完整闭环 AUN-QA 教学与认证评估流程',
    },
    exampleLines: {
      en: [
        '• End of class: Students scan the /attend QR code and submit a 60-second Exit Ticket.',
        '• Self-study on /lms: Learners complete Interactive Video checkpoints and run the APA 7 Coach before submitting assignments.',
        '• End of term: Open 13.3 to export the CLO-PLO Course Assessment & CQI Report (.docx) in seconds.',
      ],
      zh: [
        '• 课末：学生扫码签到 /attend 并顺手提交 60 秒课后反馈卡。',
        '• LMS 自学：学生完成互动视频测验节点，并在提交作业前使用 APA 7 引用自查工具。',
        '• 期末：打开 13.3 模块，一键导出课程 CLO-PLO 与 CQI 认证评估报告 (.docx)。',
      ],
    },
    tip: {
      en: 'All 5 modules run on deterministic international algorithms (FSRS-5, Grading Power, OBE Matrix, APA 7 Parser) with zero AI API key cost.',
      zh: '全部 5 个模块均采用确定性国际算法（FSRS-5、评阅权重、OBE 矩阵、APA 7 解析器），零 AI API 费用。',
    },
  },
};

const RELEASE_NOTES_I18N: Array<{
  title: { en: string; zh: string };
  highlights: { en: string[]; zh: string[] };
}> = [
  {
    title: {
      en: 'Trilingual Ecosystem (VI/EN/ZH), 25 Free Open Courses & Public Instructor Profiles',
      zh: '三语生态（越/英/中）、25 门免费公开课与教师公开主页',
    },
    highlights: {
      en: [
        'The entire Instructor Portal (/admin), Handbook (/huong-dan), and LMS (/lms) support instant switching across Vietnamese, English, and Simplified Chinese from the header.',
        'The Free Open Courses catalog at /lms now offers 25 trilingual Economics, Business & Tech courses with category filters, accent-insensitive search, star ratings, and credit badges.',
        'Launched public Instructor Profiles (/gv/<username>) and Student Profiles (/sv/<username>) so instructors can share a single link showcasing all their LMS classes.',
        'Upgraded interactive Spotlight Tours across all 12 Tabs and 9 key modals: click the "Tour" button anytime for step-by-step on-screen guidance.',
      ],
      zh: [
        '教师后台 (/admin)、使用手册 (/huong-dan) 与 LMS 门户 (/lms) 现已全面支持在顶部栏一键切换越南语、英语和简体中文。',
        '/lms 免费公开课目录已扩展至 25 门三语经济、商科与科技课程，支持分类筛选、无音调模糊搜索、星级评价与学分展示。',
        '上线公开教师主页 (/gv/<username>) 与学生主页 (/sv/<username>)，教师只需分享一个链接即可展示名下全部 LMS 课程。',
        '全面升级全部 12 个标签页与 9 个核心弹窗的交互式引导 (Spotlight Tour)：随时点击“Tour”按钮即可查看逐项界面操作提示。',
      ],
    },
  },
  {
    title: {
      en: 'VNE Points, Certificates & Testnet NFT Badges in LMS',
      zh: 'LMS 上线 VNE Points 积分、证书与测试网 NFT 徽章',
    },
    highlights: {
      en: [
        'Students earn VNE Points at /lms: +10 per completed lesson, +20 daily check-in, +120 per course certificate, across four membership tiers.',
        'In each LMS class "NFT Certificates" tab, instructors can approve eligible students, issue certificates/badges, and send free testnet NFT credentials to student wallets.',
        'Public verification page /verify/<code> lets employers or anyone verify issued certificates using the QR code printed on each certificate.',
      ],
      zh: [
        '学生可在 /lms 累积 VNE Points 积分：完成课时 +10、每日签到 +20、获得课程证书 +120，并设有四个成长等级。',
        '每个 LMS 班级的“NFT 证书”标签页支持教师审核达标学生、颁发证书与徽章，并免费将测试网 NFT 凭证发送至学生钱包。',
        '公开核验页面 /verify/<code> 支持雇主或任何人通过扫描证书上的二维码验证证书真伪。',
      ],
    },
  },
  {
    title: {
      en: 'Launched Section 12: LMS & Student Review Portal (/lms)',
      zh: '全新上线第 12 模块：LMS 教学资料与学生复习门户 (/lms)',
    },
    highlights: {
      en: [
        'Added Tab 12 (LMS) in Instructor Portal with 6-char Join Codes, QR projection, Canvas-style modules, document links (Google Drive/OneDrive/PDF — no direct server upload), YouTube embeds, and KaTeX articles.',
        'One-click import of Practice Quizzes and Flashcards from Tab 2 Question Bank, plus direct links to Tab 3 Exam Rooms.',
        'Dedicated Student Login at /lms (Email/Password, Google Sign-In, or Demo Student) with saved progress, Wrong-Answer Notebook, and Lesson Q&A.',
        'Per-student completion tracking, enrollment approval, and one-click Excel (.xlsx) progress export.',
      ],
      zh: [
        '教师后台新增第 12 标签页 (LMS)，支持 6 位加入码、二维码投屏、Canvas 式章节模块、外链资料（Google Drive/OneDrive/PDF — 不直接上传至服务器）、YouTube 视频嵌入与 KaTeX 公式讲义。',
        '支持从标签页 2 题库一键导入练习测验与记忆闪卡，并可直达标签页 3 考场。',
        '独立学生登录入口 /lms（支持邮箱密码、Google 登录或演示账号），自动保存学习进度、错题本与课程答疑。',
        '支持追踪学生完成度、审核加入申请以及一键导出 Excel 进度报表。',
      ],
    },
  },
  {
    title: {
      en: 'Launched Tab 11 Padlet-Style Group Discussions & Teaching Suite Upgrades',
      zh: '上线第 11 标签页 Padlet 式小组讨论白板及教学套件升级',
    },
    highlights: {
      en: [
        'Launched Tab 11 (Padlet-style Group Discussion Board) and standalone /thao-luan-nhom portal: supports 4 layouts (Team Columns, Masonry Wall, Stream, 2D Connector Canvas), Sketch drawing, WebP images, post moderation, anonymous projector mode, and direct Class Gradebook points sync.',
        'Added AI Question Generator in Tab 2 from topic or syllabus text; added multi-version Paper Exam Export (.docx) with OMR bubble sheets and Camera OMR Grading in Tab 3.',
        'Upgraded Tab 7 (Live Game) into a 4-in-1 Engagement Hub: Kahoot Live Arena (/kahoot), Name Picker & Folk Minigames (/minigame), Quick Poll Studio (/poll, /vote), and persistent Class Points Ledger.',
      ],
      zh: [
        '全新上线 Tab 11（类似 Padlet 的小组讨论白板）及独立入口 /thao-luan-nhom：支持 4 种布局（分组栏、瀑布墙、信息流、2D 连线画布）、手绘涂鸦、WebP 压缩图片、内容审核、大屏匿名及一键推送积分至班级积分册。',
        'Tab 2 新增 AI 智能出题助手，可根据教学大纲自动生成题库；Tab 3 新增多版本纸质试卷导出 (.docx) 与摄像头自动识别批改 OMR 答题卡功能。',
        'Tab 7（课堂互动）升级为四合一互动中心：Kahoot 实时竞赛（/kahoot）、随机点名与民俗小游戏（/minigame）、Quick Poll 课堂投票（/poll, /vote）及固定班级积分册。',
      ],
    },
  },
];

const STANDALONE_TOOLS_I18N: Record<
  string,
  {
    name: { en: string; zh: string };
    audience: { en: string; zh: string };
    description: { en: string; zh: string };
  }
> = {
  '/kahoot': {
    name: {
      en: 'Standalone Kahoot Live Studio',
      zh: '独立 Kahoot 实时竞赛工作室',
    },
    audience: {
      en: 'Instructors & Student Presenters',
      zh: '教师与汇报学生小组',
    },
    description: {
      en: 'Launch a Kahoot Live quiz room right away without signing in to /admin or creating a Course first.',
      zh: '无需先登录 /admin 后台或预先建课，即可立即创建并开启 Kahoot 实时知识竞赛。',
    },
  },
  '/minigame': {
    name: {
      en: 'Name Picker, Team Builder & Folk Minigames',
      zh: '随机点名、分组与趣味校园小游戏',
    },
    audience: {
      en: 'Instructors in Live Class',
      zh: '课堂授课教师',
    },
    description: {
      en: 'Spin random student wheels, generate balanced teams, and play interactive classroom folk minigames on the projector.',
      zh: '课堂大屏随机抽人点名、一键分组，并可组织趣味互动小游戏调动课堂气氛。',
    },
  },
  '/poll': {
    name: {
      en: 'Quick Poll Studio (Mentimeter Pro)',
      zh: 'Quick Poll 互动调查工作室',
    },
    audience: {
      en: 'Instructors & Speakers',
      zh: '教师与演讲嘉宾',
    },
    description: {
      en: 'Create Multiple Choice, Word Cloud, Scales, Ranking, or Q&A slides and present live via QR scan at /vote.',
      zh: '创建单选、词云、量表、排序及开放问答幻灯片，全班通过 /vote 扫码实时参与并大屏展示结果。',
    },
  },
  '/cham-thuyet-trinh': {
    name: {
      en: 'Group Presentation Grader (Rubric 4)',
      zh: '小组汇报评分工具 (Rubric 4)',
    },
    audience: {
      en: 'Instructors & Panels',
      zh: '教师与评审组',
    },
    description: {
      en: 'Open the 4-criterion presentation rubric combined with live student peer ratings via /peer.',
      zh: '快速打开四维度展示评分表，并可实时汇总学生在 /peer 提交的同行互评结果。',
    },
  },
  '/thao-luan-nhom': {
    name: {
      en: 'Group Discussion Board (VNE Padlet Studio)',
      zh: '小组讨论协作白板 (VNE Padlet Studio)',
    },
    audience: {
      en: 'Instructors, Team Leads & Students',
      zh: '教师、组长与全体学生',
    },
    description: {
      en: 'Launch a 4-layout Padlet-style board or join via 6-digit PIN to pin ideas, draw diagrams, and debate live.',
      zh: '创建 4 种布局的协作讨论板，或输入 6 位 PIN 码直接张贴观点、手绘图表并实时点评互动。',
    },
  },
  '/tra-cuu': {
    name: {
      en: 'Student Grade & Attendance Lookup Portal',
      zh: '学生成绩与考勤自助查询入口',
    },
    audience: {
      en: 'Students & Parents',
      zh: '学生与家长',
    },
    description: {
      en: 'Students enter their Student ID to view attendance, Minigame bonus points, exam scores, and absence bar alerts.',
      zh: '学生输入学号即可一站式查询考勤出勤率、课堂互动加分、考试成绩及缺勤禁考预警。',
    },
  },
  '/lms': {
    name: {
      en: 'LMS & 25 Free Open Courses',
      zh: 'LMS 门户与 25 门免费公开课',
    },
    audience: {
      en: 'Students & Self-Learners',
      zh: '学生与自学者',
    },
    description: {
      en: '25 trilingual open courses plus private review classes, quizzes from Tab 2, flashcards, wrong-answer notebook, VNE Points, and NFT certificates.',
      zh: '包含 25 门三语免费公开课与专属复习班、题库练习测验、记忆闪卡、错题本、VNE Points 积分与 NFT 证书。',
    },
  },
  '/verify': {
    name: {
      en: 'Certificate & NFT Badge Verification',
      zh: '证书与 NFT 徽章公开核验',
    },
    audience: {
      en: 'Employers, Instructors & Students',
      zh: '雇主、教师与学生',
    },
    description: {
      en: 'Enter a certificate code or scan its QR code to publicly verify authenticity and issuance details.',
      zh: '输入证书编号或扫描证书上的二维码，即可公开查询证书真伪及颁发详情。',
    },
  },
};

const PRE_EXAM_CHECKLIST_I18N: Array<{ en: string; zh: string }> = [
  {
    en: 'Signed in to your official Instructor account (top-right corner shows your name/email, not Demo Mode).',
    zh: '已登录正式教师账号（右上角显示您的姓名/邮箱，而非演示模式 Demo）。',
  },
  {
    en: 'Clicked "Save Session Config" in Tab 3 after editing duration, chapter matrix, or anti-cheat thresholds.',
    zh: '已在 Tab 3 修改时长、章节题量矩阵或防作弊参数后点击“保存场次配置”。',
  },
  {
    en: 'The target Exam Session in Tab 4 is OPEN and you have noted the exact 6-digit PIN for your class.',
    zh: 'Tab 4 中对应考场状态已处于开启 (OPEN)，并已记下待会儿向班级公布的 6 位房间 PIN 码。',
  },
  {
    en: 'Reminded students to open the exam link directly in Chrome (Android) or Safari (iPhone), NOT inside the Zalo / Messenger in-app browser.',
    zh: '已提醒学生务必使用 Chrome (Android) 或 Safari (iPhone) 浏览器打开考试链接，切勿在社交聊天软件内置浏览器中直接作答。',
  },
];

const FAQ_ITEMS_I18N: Array<{ q: { en: string; zh: string }; a: { en: string; zh: string } }> = [
  {
    q: {
      en: 'A student entered the right 6-digit PIN but cannot enter the exam room?',
      zh: '学生输入了正确的 6 位 PIN 码却无法进入考场？',
    },
    a: {
      en: 'Open Tab 4 (Live Proctoring) and check whether the session status is OPEN rather than DRAFT or CLOSED. If not yet open, click "Open Exam Room Now".',
      zh: '请进入 Tab 4（实时监考）确认该场次是否处于 OPEN（已开启）状态，而非草稿 (DRAFT) 或已关闭 (CLOSED)。若未开启，点击“立即开放考场”即可。',
    },
  },
  {
    q: {
      en: 'What should I do if a student gets a red locked screen alert mid-exam?',
      zh: '学生考试途中屏幕突然锁死并出现红色违规提示该怎么处理？',
    },
    a: {
      en: 'This happens when a student switches apps too many times, stays away past the limit, or triggers a screenshot shortcut. Ask them briefly: if legitimate, click "Unlock" next to their name in Tab 4 so they can resume.',
      zh: '这是因为学生切换应用次数/离屏秒数超限，或触发了截屏快捷键。请现场确认情况：若属正当操作误触，在 Tab 4 姓名旁点击“解锁”即可让他继续作答。',
    },
  },
  {
    q: {
      en: 'If I click the trash icon to delete old Exam Sessions, will my master Exam disappear?',
      zh: '如果点击垃圾桶图标删掉旧的考试场次，主试卷会被一起删掉吗？',
    },
    a: {
      en: 'No. Master Exams in Tab 3 and Questions in Tab 2 are stored completely separately from Live Sessions. You can safely delete test or past sessions without affecting any master Exam.',
      zh: '不会。Tab 3 中的主试卷与 Tab 2 中的题库完全独立保存。您可以放心删除测试场次或往期场次，主试卷与题库不会受到任何影响。',
    },
  },
  {
    q: {
      en: 'I changed the duration from 15 to 30 minutes in Tab 3, why do students still see 15 minutes?',
      zh: '我在 Tab 3 把时间从 15 分钟改成了 30 分钟，为什么学生端还是显示 15 分钟？',
    },
    a: {
      en: 'You likely forgot to click "Save Session Config" at the bottom of Tab 3. Click Save and ask students to refresh their browser tab.',
      zh: '可能是尚未点击 Tab 3 底部区域的“保存场次配置”按钮。请点击保存并提醒学生刷新页面。',
    },
  },
  {
    q: {
      en: 'Can students see their scores immediately after submitting?',
      zh: '学生交卷后可以立即看到分数吗？',
    },
    a: {
      en: 'Yes (if score/answer visibility is enabled in Tab 3). Results appear right on screen upon submission and a summary receipt is automatically sent to the student’s email.',
      zh: '可以（只要您在 Tab 3 开启了交卷后显示分数/答案选项）。学生提交后会直接在屏幕看到成绩，系统也会同步发送成绩回执至学生填写的邮箱。',
    },
  },
  {
    q: {
      en: 'How can students look up attendance, Minigame bonuses, and exam bar warnings themselves?',
      zh: '怎样让学生自助查询考勤记录、互动加分以及是否触发禁考预警？',
    },
    a: {
      en: 'Open Tab 9 (Gradebook), select the class, and click "Student /tra-cuu Link" to copy the URL for your class. Students simply enter their Student ID to view their complete progress record.',
      zh: '进入 Tab 9（成绩册），选择对应班级后点击“复制学生 /tra-cuu 链接”发给全班。学生只需输入学号，即可查看完整平时表现与各科明细。',
    },
  },
  {
    q: {
      en: 'What should I watch out for when scanning paper OMR sheets via Camera?',
      zh: '使用摄像头批量扫描批改纸质 OMR 答题卡时需要注意什么？',
    },
    a: {
      en: 'Use the exact OMR sheet template generated by "Export Paper Exam (.docx)" in Tab 3 (with all 4 corner alignment squares), place the sheet on a flat well-lit surface, and align all 4 corners inside the camera frame.',
      zh: '请务必使用 Tab 3“导出纸质试卷 (.docx)”配套生成的标准 OMR 答题卡（含四角定位黑块），将答题纸平整铺在光线充足的桌面，并让四个角完整落入取景框内。',
    },
  },
  {
    q: {
      en: 'How do I attach slides/PDFs and issue NFT certificates in Tab 12 (LMS)?',
      zh: '在 Tab 12 (LMS) 中如何添加课件/PDF 资料以及为学生颁发 NFT 证书？',
    },
    a: {
      en: 'For speed and reliability, LMS lessons attach external document links (Google Drive, OneDrive, online PDF, or YouTube videos) instead of uploading files directly to the server. Once students finish the course, open the class "NFT Certificates" tab to approve and issue credentials; every certificate includes a QR code verifiable at /verify.',
      zh: '为保证加载速度与存储稳定性，LMS 课程采用外链方式挂载资料（Google Drive、OneDrive、在线 PDF 或 YouTube 视频），不直接上传大文件至服务器。学生完成课程后，进入班级的“NFT 证书”标签页即可审核颁发；每张证书均附带可在 /verify 核验的二维码。',
    },
  },
  {
    q: {
      en: 'How can I replay the interactive Spotlight Tour or switch between Vietnamese, English, and Chinese?',
      zh: '如何重新开启交互式引导 (Spotlight Tour) 或切换越/英/中界面语言？',
    },
    a: {
      en: 'Use the language switcher (VI / EN / ZH) and the "Tour" button on the Instructor Portal (/admin) top bar anytime to replay step-by-step guidance for each tab. Major popup modals also include their own "Tour" button explaining each field.',
      zh: '您可随时点击教师后台 (/admin) 顶部栏的语言切换器（VI / EN / 中文）切换界面语言，或点击“Tour”按钮按标签页重播交互式分步引导。主要操作弹窗内也配有专属“Tour”按钮逐项讲解表单内容。',
    },
  },
];

export function getLocalizedGuideReleaseNotes(base: GuideReleaseNote[]): GuideReleaseNote[] {
  return base.map((note, idx) => {
    const tr = RELEASE_NOTES_I18N[idx];
    if (!tr) return note;
    return {
      date: note.date,
      title: tx({ vi: note.title, en: tr.title.en, zh: tr.title.zh }),
      highlights: note.highlights.map((item, i) =>
        tx({
          vi: item,
          en: tr.highlights.en[i] ?? item,
          zh: tr.highlights.zh[i] ?? item,
        }),
      ),
    };
  });
}

export function getLocalizedAdminTabSpec(step: AdminTabGuideSpec): AdminTabGuideSpec {
  const tr = ADMIN_TAB_CONTENT_I18N[step.id];
  if (!tr) return step;
  return {
    ...step,
    title: tx({ vi: step.title, en: tr.title.en, zh: tr.title.zh }),
    frequency: tx({ vi: step.frequency, en: tr.frequency.en, zh: tr.frequency.zh }),
    summary: tx({ vi: step.summary, en: tr.summary.en, zh: tr.summary.zh }),
    actions: step.actions.map((a, idx) =>
      tx({ vi: a, en: tr.actions.en[idx] ?? a, zh: tr.actions.zh[idx] ?? a }),
    ),
    exampleTitle: tx({
      vi: step.exampleTitle,
      en: tr.exampleTitle.en,
      zh: tr.exampleTitle.zh,
    }),
    exampleLines: step.exampleLines.map((line, idx) =>
      tx({
        vi: line,
        en: tr.exampleLines.en[idx] ?? line,
        zh: tr.exampleLines.zh[idx] ?? line,
      }),
    ),
    tip:
      step.tip && tr.tip
        ? tx({ vi: step.tip, en: tr.tip.en, zh: tr.tip.zh })
        : step.tip,
    warning:
      step.warning && tr.warning
        ? tx({ vi: step.warning, en: tr.warning.en, zh: tr.warning.zh })
        : step.warning,
  };
}

export function getLocalizedStandaloneTools(
  base: StandaloneToolLink[],
): StandaloneToolLink[] {
  return base.map((tool) => {
    const tr = STANDALONE_TOOLS_I18N[tool.path];
    if (!tr) return tool;
    return {
      path: tool.path,
      name: tx({ vi: tool.name, en: tr.name.en, zh: tr.name.zh }),
      audience: tx({ vi: tool.audience, en: tr.audience.en, zh: tr.audience.zh }),
      description: tx({
        vi: tool.description,
        en: tr.description.en,
        zh: tr.description.zh,
      }),
    };
  });
}

export function getLocalizedPreExamChecklist(base: string[]): string[] {
  return base.map((item, idx) => {
    const tr = PRE_EXAM_CHECKLIST_I18N[idx];
    return tr ? tx({ vi: item, en: tr.en, zh: tr.zh }) : item;
  });
}

export function getLocalizedInstructorFaq(
  base: Array<{ q: string; a: string }>,
): Array<{ q: string; a: string }> {
  return base.map((item, idx) => {
    const tr = FAQ_ITEMS_I18N[idx];
    if (!tr) return item;
    return {
      q: tx({ vi: item.q, en: tr.q.en, zh: tr.q.zh }),
      a: tx({ vi: item.a, en: tr.a.en, zh: tr.a.zh }),
    };
  });
}
