<?php
/**
 * Settings defaults + getters.
 *
 * @package Checkmate_Content
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default settings for all flat sections.
 *
 * @return array
 */
function cm_content_settings_defaults() {
	$terms_body_html = <<<'HTML'
<h2>1. Chấp Thuận Điều Khoản Chung</h2>
<p>Việc bạn truy cập, đăng ký hoặc sử dụng dịch vụ IELTS Checkmate đồng nghĩa với việc bạn đã đọc, hiểu và đồng ý bị ràng buộc bởi toàn bộ các Điều khoản này. <strong>Nếu bạn không đồng ý với bất kỳ điều khoản nào, bạn không được phép sử dụng dịch vụ của chúng tôi.</strong></p>
<h2>2. Quy Định Về Tài Khoản Người Dùng</h2>
<p>Khi tạo và duy trì tài khoản trên IELTS Checkmate, bạn cam kết:</p>
<ul>
<li>Cung cấp thông tin cá nhân và tài khoản <strong>chính xác, đầy đủ và cập nhật</strong>.</li>
<li><strong>Bảo mật thông tin đăng nhập</strong> của mình (tên người dùng và mật khẩu).</li>
<li><strong>Chịu hoàn toàn trách nhiệm</strong> về mọi hành vi và hoạt động diễn ra dưới tài khoản của mình.</li>
</ul>
<h2>3. Quyền Sở Hữu Trí Tuệ (IP)</h2>
<p>Tất cả nội dung có trên IELTS Checkmate, bao gồm (nhưng không giới hạn): văn bản, đồ họa, giao diện, hình ảnh, âm thanh, video, phần mềm, thiết kế và các tài liệu khác, đều thuộc <strong>quyền sở hữu độc quyền</strong> của IELTS Checkmate hoặc bên cấp phép hợp pháp.</p>
<p>Bạn không được phép sao chép, tái bản, phân phối, sửa đổi, chuyển nhượng, tạo ra các sản phẩm phái sinh hoặc sử dụng nội dung này cho mục đích thương mại mà không có sự <strong>cho phép bằng văn bản</strong> của chúng tôi.</p>
<h2>4. Quy Tắc Sử Dụng Dịch Vụ</h2>
<p>Bạn đồng ý sử dụng dịch vụ IELTS Checkmate một cách hợp pháp và có trách nhiệm. Bạn cam kết không thực hiện các hành vi sau:</p>
<ul>
<li>Sử dụng dịch vụ cho bất kỳ mục đích nào <strong>vi phạm pháp luật</strong> hiện hành.</li>
<li><strong>Xâm phạm quyền sở hữu trí tuệ</strong> của IELTS Checkmate hoặc bất kỳ bên thứ ba nào.</li>
<li><strong>Gây rối, phá hoại</strong> hoặc làm gián đoạn hoạt động bình thường của dịch vụ, máy chủ, hoặc mạng lưới kết nối.</li>
<li>Thực hiện việc thu thập hoặc khai thác thông tin người dùng khác mà <strong>không được sự cho phép</strong>.</li>
</ul>
<h2>5. Thanh Toán và Chính Sách Hoàn Tiền (Đối Với Dịch Vụ Trả Phí)</h2>
<p>Đối với các dịch vụ yêu cầu thanh toán:</p>
<ul>
<li><strong>Giá cả và phương thức thanh toán</strong> sẽ được công bố rõ ràng tại thời điểm mua dịch vụ.</li>
<li>Chúng tôi có quyền <strong>thay đổi giá dịch vụ</strong> và sẽ thông báo trước cho người dùng.</li>
<li>Chính sách <strong>hoàn tiền</strong> sẽ được áp dụng theo các quy định và điều kiện cụ thể được công bố cho từng gói dịch vụ.</li>
</ul>
<h2>6. Giới Hạn Trách Nhiệm Pháp Lý</h2>
<p>IELTS Checkmate và các bên liên quan sẽ <strong>không chịu trách nhiệm</strong> pháp lý đối với bất kỳ thiệt hại trực tiếp, gián tiếp, ngẫu nhiên hoặc hậu quả nào phát sinh từ việc bạn sử dụng hoặc không thể sử dụng dịch vụ của chúng tôi.</p>
<h2>7. Thay Đổi và Sửa Đổi Điều Khoản</h2>
<p>Chúng tôi có quyền sửa đổi hoặc cập nhật các Điều khoản này bất cứ lúc nào mà không cần thông báo trước. Các thay đổi sẽ có hiệu lực ngay khi được đăng tải trên trang web.</p>
<p>Việc bạn <strong>tiếp tục sử dụng</strong> dịch vụ IELTS Checkmate sau khi các thay đổi được đăng tải đồng nghĩa với việc bạn đã chấp nhận và đồng ý với các Điều khoản mới được sửa đổi.</p>
<h2>8. Thông Tin Liên Hệ</h2>
<p>Nếu bạn có bất kỳ câu hỏi nào liên quan đến các Điều khoản Sử dụng này, vui lòng liên hệ với chúng tôi qua:</p>
<ul><li><strong>Email:</strong> microgem.edtech@gmail.com</li></ul>
HTML;

	$privacy_body_html = <<<'HTML'
<h2>1. Các Loại Thông Tin Chúng Tôi Thu Thập</h2>
<p>Khi bạn truy cập và sử dụng IELTS Checkmate, chúng tôi thu thập những thông tin sau:</p>
<ul>
<li><strong>Thông tin Tài khoản:</strong> Số điện thoại, Email và tên người dùng.</li>
<li><strong>Dữ liệu Học tập:</strong> Tiến độ và kết quả học tập của bạn trên ứng dụng.</li>
<li><strong>Thông tin Kỹ thuật:</strong> Dữ liệu về thiết bị và trình duyệt bạn sử dụng để truy cập dịch vụ.</li>
</ul>
<h2>2. Mục Đích Sử Dụng Thông Tin</h2>
<p>Chúng tôi sử dụng dữ liệu thu thập được cho các mục đích:</p>
<ul>
<li><strong>Vận hành và Cải thiện Dịch vụ:</strong> Cung cấp, duy trì và phát triển các tính năng của IELTS Checkmate.</li>
<li><strong>Cá nhân hóa Trải nghiệm:</strong> Điều chỉnh nội dung và môi trường học tập phù hợp với nhu cầu cá nhân của bạn.</li>
<li><strong>Truyền thông:</strong> Gửi thông báo cần thiết về khóa học, cập nhật dịch vụ và các thông tin liên quan khác.</li>
<li><strong>Phân tích và Hiệu suất:</strong> Đánh giá hiệu suất hệ thống để liên tục tối ưu hóa dịch vụ.</li>
</ul>
<h2>3. Bảo Mật Thông Tin Cá Nhân</h2>
<p>Chúng tôi áp dụng các biện pháp bảo mật kỹ thuật và tổ chức phù hợp để bảo vệ thông tin của bạn khỏi việc truy cập, sử dụng hoặc tiết lộ trái phép. Tuy nhiên, xin lưu ý rằng không có hệ thống truyền tải dữ liệu nào qua Internet hay phương thức lưu trữ điện tử nào là an toàn tuyệt đối 100%.</p>
<h2>4. Chia Sẻ Thông Tin</h2>
<p>IELTS Checkmate <strong>cam kết không bán, trao đổi hoặc chuyển giao thông tin cá nhân</strong> của bạn cho các bên thứ ba vì mục đích thương mại.</p>
<p>Thông tin có thể được chia sẻ với các <strong>bên thứ ba đáng tin cậy</strong> hỗ trợ chúng tôi vận hành trang web và cung cấp dịch vụ, với điều kiện họ đồng ý giữ bí mật thông tin này.</p>
<h2>5. Về Cookie</h2>
<p>Chúng tôi sử dụng cookie để theo dõi hoạt động và cải thiện trải nghiệm của bạn trên trang web. Bạn có quyền từ chối hoặc quản lý cookie thông qua cài đặt trình duyệt của mình, nhưng việc này có thể làm ảnh hưởng đến chức năng và trải nghiệm của một số phần trong dịch vụ.</p>
<h2>6. Thay Đổi Chính Sách Bảo Mật</h2>
<p>Chúng tôi có thể cập nhật Chính sách Bảo mật này theo thời gian. Khi có thay đổi quan trọng, chúng tôi sẽ thông báo cho bạn qua email hoặc thông báo rõ ràng trên trang web để bạn có thể xem xét các thay đổi đó.</p>
<h2>7. Liên Hệ</h2>
<p>Nếu bạn có bất kỳ câu hỏi hoặc thắc mắc nào liên quan đến Chính sách Bảo mật này, vui lòng liên hệ với chúng tôi qua:</p>
<ul><li><strong>Email:</strong> microgem.edtech@gmail.com</li></ul>
HTML;

	return array(
		'header'       => array(
			'logo_id'         => '0',
			'cta_outline'     => 'Liên hệ tư vấn',
			'cta_login'       => 'Đăng nhập',
			'cta_dashboard'   => 'Vào học',
			'menu_items'      => "IELTS Checkmate|#system\nLịch khai giảng|#schedule\nKhóa học|#courses\nNền tảng|#platform\nGiảng viên|#teachers\nHọc viên|#feedback",
		),
		'hero'         => array(
			'eyebrow'          => 'Học có người dẫn · Luyện cùng AI',
			'title_prefix'     => 'Tăng band IELTS bằng ',
			'title_mark'       => 'dữ liệu thật',
			'title_suffix'     => ', không học mò.',
			'description'      => 'IELTS Checkmate kết hợp lớp học Live tương tác (tối đa 10 học viên) cùng nền tảng ICP & AI theo dõi sát điểm nghẽn từng kỹ năng—để giảng viên điều chỉnh đúng thứ bạn cần cải thiện mỗi tuần.',
			'cta_primary'      => 'Test đầu vào miễn phí →',
			'cta_primary_href' => '#test',
			'cta_ghost'        => 'Khám phá lộ trình',
			'cta_ghost_href'   => '#courses',
			'strips'           => "Tối đa 10 học viên / lớp\nGiảng viên 8.0 – 8.5 IELTS\nCam kết đầu ra minh bạch",
			'skills'           => "Listening|6.5 ↗|up|78%\nReading|6.5 ↗|up|80%\nSpeaking|5.5 →|flat|62%\nWriting|5.0 ↓|down|52%",
			'board_small'      => 'Hồ sơ tiến độ học viên · Tuần 6/10',
			'board_title'      => 'Lộ trình IELTS Level 6.5+',
			'board_goal_label' => 'Mục tiêu',
			'board_goal'       => '5.0 → 6.5',
			'insight_label'    => 'AI phát hiện điểm nghẽn',
			'insight_title'    => 'Writing · Task Response',
			'insight_body'     => 'Lập luận đoạn thân bài 2 còn thiếu ví dụ cụ thể, lặp cấu trúc câu đơn.',
			'action_label'     => 'Giảng viên điều chỉnh',
			'action_title'     => 'Giao 2 bài Task 2 trọng tâm',
			'action_body'      => 'Chữa trực tiếp dàn ý trong buổi Live thứ 5 & kiểm tra lại sau 7 ngày.',
		),
		'pain'         => array(
			'kicker'      => 'Mất bản đồ?',
			'title_line1' => 'Bạn không mất gốc.',
			'title_mark'  => 'Bạn đang mất bản đồ.',
			'description' => 'Học nhiều nhưng không biết đang ở đâu, đang yếu gì và cần làm gì tiếp theo là lý do rất nhiều người đứng band.',
			'cta_label'   => 'Kiểm tra band hiện tại miễn phí →',
			'cta_href'    => '#test',
			'cards'       => "🧭|orange|Học nhiều nhưng không biết mình đang ở đâu|Không có dữ liệu trình độ đủ rõ, bạn dễ học theo cảm giác và chọn sai điểm bắt đầu.\n📉|teal|Học mãi nhưng band không tăng|Cày thêm đề không đồng nghĩa với tiến bộ nếu bạn chưa biết kỹ năng nào đang kéo điểm xuống.\n🎯|sun|Biết mục tiêu nhưng không biết đường đi|Bạn cần 5.5, 6.5 hay 7.0 — nhưng chưa biết ưu tiên kỹ năng nào để đi tới đó.",
		),
		'positioning'  => array(
			'kicker'      => 'Why IELTS Checkmate',
			'title_line1' => 'Một hệ thống học IELTS,',
			'title_line2' => 'không chỉ một khóa học.',
			'description' => 'Teacher-led × AI-informed × Band-specific — con người dẫn đường, công nghệ giúp việc theo sát chính xác hơn.',
			'cards'       => "T|t|Teacher-led|Giảng viên là người ra quyết định.|Đọc dữ liệu, xác định điểm nghẽn và điều chỉnh ưu tiên học tập cho từng học viên.\nAI|ai|AI-informed|AI biến mỗi lần luyện tập thành dữ liệu.|AI hỗ trợ Speaking/Writing, ghi nhận bài tập và phát hiện lỗi, xu hướng lặp lại.\nB|b|Band-specific|Mỗi chặng học có một mục tiêu rõ ràng.|Không học IELTS chung chung. Bạn học những gì cần thiết để tiến tới band tiếp theo.",
		),
		'system'       => array(
			'kicker'      => 'IELTS Checkmate Learning System',
			'title_line1' => 'Học tập tạo dữ liệu.',
			'title_line2' => 'Dữ liệu thay đổi cách bạn được học.',
			'description' => 'IELTS Checkmate là cơ chế vận hành biến dữ liệu học tập thành quyết định dạy học cá nhân hóa.',
			'footer'      => 'Check → Map → AI Practice → Track & Teach → Evaluate. Ghép các bước lại, bạn được CHECK + M·A·T·E = CHECKMATE.',
			'steps'       => "C|Check|Test đầu vào và đánh giá từng kỹ năng.\nM|Map|Tạo lộ trình ban đầu theo band và mục tiêu.\nA|AI Practice|AI hỗ trợ luyện và phản hồi Speaking/Writing.\nT|Track & Teach|Theo dõi xu hướng để giáo viên điều chỉnh.\nE|Evaluate & Evolve|Kiểm tra định kỳ và cập nhật chặng tiếp theo.",
		),
		'aidemo'       => array(
			'kicker'      => 'IELTS Checkmate in action',
			'title_line1' => 'AI nhìn thấy gì.',
			'title_mark'  => 'Giảng viên làm gì.',
			'description' => 'AI cung cấp dữ liệu và phản hồi tức thì. Giảng viên vẫn là người quyết định cách dạy. Bấm chọn từng kỹ năng bên dưới để xem cách hệ thống phối hợp:',
			'cta_label'   => 'Test đầu vào miễn phí →',
			'cta_href'    => '#test',
			'panel_skills_title'     => 'Xu hướng kỹ năng',
			'panel_skills_hint'      => 'Chọn kỹ năng',
			'panel_bottleneck_title' => 'Điểm nghẽn được phát hiện',
			'panel_teacher_title'    => 'Giảng viên điều chỉnh',
			'panel_teacher_sub'      => 'Kế hoạch can thiệp cá nhân hóa dựa trên dữ liệu luyện tập',
			'panel_actions_label'    => 'Hành động của giảng viên trong tuần',
			'panel_task_label'       => 'Nhiệm vụ giao trên nền tảng ICP:',
			'panel_footer'           => 'Toàn bộ tiến độ được lưu tự động và theo dõi sát sao.',
			'skill_writing_meta'        => 'Writing|5.0 ↓|down|Dữ liệu tuần 5|Writing · Task Response|5.0 → 6.0|62',
			'skill_writing_bottlenecks' => "Task Response: Ý tưởng chưa phát triển đủ sâu\nLỗi lặp lại trong cấu trúc câu đơn & liên từ\nThiếu ví dụ cụ thể cho luận điểm đoạn thân bài 2",
			'skill_writing_actions'     => "Tăng cường 2 bài Writing Task 2 trọng tâm theo dạng Opinion\nChữa trực tiếp khung lập luận (outline) ngay trong buổi Live\nBổ sung feedback chi tiết theo từng lỗi ngữ pháp lặp lại\nKiểm tra lại tiến độ viết sau 7 ngày trên hệ thống",
			'skill_writing_task'        => 'AI Writing Feedback · 2 bài Task 2',
			'skill_speaking_meta'        => 'Speaking|5.5 →|flat|Dữ liệu tuần 5|Speaking · Fluency & Coherence|5.5 → 6.5|70',
			'skill_speaking_bottlenecks' => "Ngập ngừng (hesitation) nhiều ở Part 2 sau giây thứ 45\nPhát âm thiếu âm cuối (ending sounds) ở các từ học thuật\nTừ nối câu còn đơn giản, chưa mở rộng được câu trả lời Part 3",
			'skill_speaking_actions'     => "Luyện cấu trúc mở rộng ý 3 bước cho Speaking Part 2 & 3\nGiảng viên sửa trực tiếp ngữ điệu & nhấn âm trong lớp Live\nGiao luyện nói mỗi ngày 10 phút theo chủ đề sát đề thi thật\nChấm lại điểm trôi chảy & phát âm vào cuối tuần",
			'skill_speaking_task'        => 'Topic Talk AI · 3 chủ đề Part 2',
			'skill_listening_meta'        => 'Listening|6.0 ↗|up|Dữ liệu tuần 5|Listening · Section 3 & 4|6.0 → 7.0|78',
			'skill_listening_bottlenecks' => "Dễ mất tập trung khi gặp thông tin gây nhiễu (distractors)\nTốc độ nhận diện paraphrase ở dạng Multiple Choice còn chậm\nSai chính tả số ít/số nhiều ở câu điền từ Section 4",
			'skill_listening_actions'     => "Rèn kỹ thuật gạch từ khóa & dự đoán loại từ trước khi nghe\nPhân tích bẫy distractors điển hình trong buổi Live\nLuyện nghe chép chính tả đoạn ngắn cho các từ học thuật\nLàm 1 bài Mini Mock Test Section 3–4 có tính giờ",
			'skill_listening_task'        => 'Virtual Test Room · Listening Drill',
			'skill_reading_meta'        => 'Reading|6.5 ↗|up|Dữ liệu tuần 5|Reading · True / False / Not Given|6.5 → 7.5|84',
			'skill_reading_bottlenecks' => "Phân vân giữa False và Not Given do suy diễn ngoài bài đọc\nTốn quá 22 phút cho Passage 3 khiến thiếu giờ soát bài\nChưa nhận diện nhanh từ đồng nghĩa học thuật",
			'skill_reading_actions'     => "Áp dụng quy trình đối chiếu mệnh đề chính xác 3 bước\nLuyện chiến thuật phân bổ thời gian 15–20–25 phút\nTổng hợp bộ từ đồng nghĩa (synonym bank) theo chủ đề yếu\nThi thử full Reading 60 phút trên phòng thi ảo",
			'skill_reading_task'        => 'Virtual Test Room · Full Reading',
		),
		'schedule'     => array(
			'kicker'      => 'Live class',
			'title'       => 'Lịch khai giảng sắp tới',
			'description' => 'Chọn theo trình độ và lịch phù hợp. Tất cả lớp đều học live qua nền tảng IELTS Checkmate.',
			'filters'     => "Tất cả|all\nBand 2.5|2.5\nBand 3.5|3.5\nBand 4.5|4.5\nBand 5.5|5.5\nBand 6.5+|6.5+\nHọc Online|online",
		),
		'platform'     => array(
			'kicker'           => 'Learning experience',
			'title'            => 'Trải nghiệm học tập toàn diện',
			'description'      => 'Live class là nơi giảng viên dẫn đường. Nền tảng là nơi toàn bộ quá trình luyện tập được ghi nhận.',
			'features'         => "Live Class|teal|Học trực tiếp cùng giảng viên IELTS 8.0–8.5, sĩ số tối đa 10 học viên, tương tác và nhận phản hồi ngay trong buổi học.\nAI Practice|orange|Luyện Speaking qua Topic Talk và chấm chữa Writing chi tiết 24/7, ghi nhận lỗi lặp lại theo đúng tiêu chí IELTS.\nSkill Tracking|teal|Theo dõi xu hướng 4 kỹ năng và mức độ hoàn thành bài tập theo từng tuần để không bỏ sót điểm yếu nào.\nProgress Evaluation|sun|Kiểm tra định kỳ trong phòng thi ảo Virtual Test Room và cập nhật lộ trình sát với ngày thi thực tế.",
			'personalized_kicker' => 'Personalized by data',
			'personalized_title_line1' => 'Cùng một lớp.',
			'personalized_title_line2' => 'Không nhất thiết cùng một ưu tiên.',
			'personalized_description' => 'Dữ liệu luyện tập ngoài giờ học giúp giảng viên biết chính xác mỗi học viên đang cần gì tiếp theo.',
			'student_a_name'        => 'Học viên A',
			'student_a_tag'         => 'Ưu tiên Writing',
			'student_a_tag_class'   => 'sun',
			'student_a_metric'      => 'Task Response',
			'student_a_metric_value'=> '55% mục tiêu',
			'student_a_progress'    => '55',
			'student_a_items'       => "Hoàn thành 2 dàn ý Task 2 dạng Opinion\nSửa lỗi lặp cấu trúc câu với AI Writing",
			'student_b_name'        => 'Học viên B',
			'student_b_tag'         => 'Ưu tiên Speaking',
			'student_b_tag_class'   => 'jade',
			'student_b_metric'      => 'Fluency & Coherence',
			'student_b_metric_value'=> '72% mục tiêu',
			'student_b_progress'    => '72',
			'student_b_items'       => "Luyện 3 chủ đề Topic Talk Part 2 (2 phút)\nGiảm ngập ngừng (hesitation) & nối ý tự nhiên",
		),
		'proof'        => array(
			'kicker'      => 'Proof',
			'title'       => 'Tiến bộ phải có biên lai.',
			'description' => 'Không chỉ kể cảm nhận. Mọi bước tiến đều được theo dõi bằng bài tập, biểu đồ kỹ năng, kiểm tra định kỳ và kết quả thi thật.',
			'steps'       => "Before|Band / skill ban đầu|jade\nWeek 1–5|Dữ liệu luyện tập|jade\nFeedback|Lỗi được xác định|jade\nAdjust|Giảng viên điều chỉnh|jade\nAfter|Kết quả thi thật|coral",
			'chart_title' => 'Biểu đồ tiến bộ thực tế',
			'chart_sub'   => 'Học viên Nguyễn Hoàng Phúc · Lộ trình 12 tuần',
			'chart_badge' => '✓ Kết quả thi thật đã xác thực',
			'chart_bars'  => "Tuần 1|4.5|40%|muted\nTuần 6|5.5|62%|jade\nTuần 12 (Thi thật)|6.5|86%|dark",
			'chart_in'    => '4.5 Overall',
			'chart_out'   => '6.5 Overall (+2.0 Band)',
			'sample_title'=> 'Biên lai chấm chữa AI + Giảng viên',
			'sample_sub'  => 'Mẫu sửa bài Writing Task 2 trực tiếp trên hệ thống',
			'sample_badge'=> 'Writing Task 2',
			'sample_label'=> 'Câu gốc & Gợi ý nâng cấp:',
			'sample_prefix' => 'Many people think that ',
			'sample_del_1'  => 'technology make life easy',
			'sample_ins_1'  => 'technological advancements streamline daily routines',
			'sample_mid'     => ', but it also ',
			'sample_del_2'  => 'gives bad effects',
			'sample_ins_2'  => 'poses significant drawbacks',
			'sample_suffix'  => ' to face-to-face communication.',
			'sample_note' => 'Nhận xét giảng viên: Đã sửa lỗi chia động từ & nâng cấp collocation để đạt tiêu chí Lexical Resource band 6.5+.',
			'criteria'    => "TR|6.5|0\nCC|6.5|0\nLR|7.0|1\nGRA|6.0|0",
			'stats'       => "4 kỹ năng|được theo dõi xuyên suốt từng tuần|coral\nIELTS Checkmate|vòng lặp học tập – dữ liệu – điều chỉnh|\n1 → 1|tư vấn lộ trình cá nhân hóa theo band|coral",
		),
		'teachers'     => array(
			'kicker'      => 'Teacher-led',
			'title'       => 'Công nghệ giúp giáo viên nhìn thấy nhiều hơn.',
			'description' => 'Đội ngũ giảng viên là người chịu trách nhiệm đọc dữ liệu, điều chỉnh ưu tiên và dẫn học viên tới band tiếp theo.',
		),
		'feedback'     => array(
			'kicker'      => 'Học viên',
			'title'       => 'Họ đã tăng band như thế nào.',
			'description' => 'Phản hồi thật từ học viên đã học với hệ thống Checkmate.',
		),
		'commitment'   => array(
			'kicker'      => 'Commitment',
			'title'       => 'Cam kết đồng hành đến khi bạn đạt band mục tiêu',
			'description' => 'Chính sách sòng phẳng, minh bạch ngay từ ngày nhập học—không điều khoản ẩn:',
			'items'       => "Tham gia tối thiểu **85% buổi học Live** cùng giảng viên.\nHoàn thành tối thiểu **80% bài tập & kiểm tra định kỳ** trên nền tảng ICP.\nĐược **học bổ sung & duy trì quyền truy cập miễn phí** cho đến khi đạt band cam kết.",
			'cta_label'   => 'Xem chi tiết chính sách cam kết →',
			'cta_href'    => '#tu-van',
		),
		'final_cta'    => array(
			'kicker'      => 'Bắt đầu từ trình độ của bạn',
			'title_line1' => 'Đừng đoán band của bạn.',
			'title_line2' => 'Hãy đo nó.',
			'description' => 'Test đầu vào miễn phí để biết chính xác bạn đang ở đâu, điểm nghẽn nằm ở kỹ năng nào và chặng tiếp theo cần học gì.',
			'pills'       => "✓ 20 phút làm bài\n✓ Báo cáo điểm nghẽn 4 kỹ năng\n✓ Hoàn toàn miễn phí",
			'cta_label'   => 'Làm bài test đầu vào miễn phí →',
		),
		'contact'      => array(
			'kicker'           => 'Tư vấn lộ trình',
			'title'            => 'Bắt đầu bằng một cuộc trò chuyện đúng vấn đề.',
			'description'      => 'Để lại thông tin. Đội ngũ học thuật Checkmate sẽ tư vấn band hiện tại, mục tiêu và lớp phù hợp nhất cho bạn.',
			'current_band_opts'=> "Chưa rõ|Chưa rõ / Mất gốc\n2.5 - 3.5|Khoảng 2.5 – 3.5\n4.0 - 4.5|Khoảng 4.0 – 4.5\n5.0 - 5.5|Khoảng 5.0 – 5.5\n6.0+|Từ 6.0 trở lên",
			'target_opts'      => "Foundation / 2.5+|Xây nền Foundation (2.5+)\n3.5|IELTS 3.5\n4.5|IELTS 4.5\n5.5|IELTS 5.5\n6.5+|IELTS 6.5+\n7.0+|IELTS 7.0+",
			'pain_opts'        => "Mất gốc / Nền yếu\nKẹt Writing & Speaking\nCần thi gấp 3–6 tháng\nChưa biết band hiện tại\nNgười đi làm ít thời gian",
			'submit_label'     => 'Gửi yêu cầu tư vấn →',
		),
		'faq'          => array(
			'kicker'      => 'FAQ',
			'title'       => 'Câu hỏi thường gặp',
			'description' => 'Những thắc mắc phổ biến trước khi bắt đầu lộ trình.',
		),
		'footer'       => array(
			'logo_id'          => '0',
			'tagline_1'        => 'Học thông minh hơn. Tiến xa hơn.',
			'tagline_2'        => 'Học có người dẫn. Luyện cùng AI. Lộ trình dành riêng cho bạn.',
			'company'          => 'CÔNG TY TNHH CÔNG NGHỆ GIÁO DỤC MICROGEM',
			'license'          => 'Giấy chứng nhận số: 0110742445',
			'col_product_title'=> 'Sản phẩm',
			'col_product'      => "Khóa học|#courses\nNền tảng học tập|#platform\nIELTS Checkmate|#system",
			'col_support_title'=> 'Hỗ trợ',
			'col_support'      => "Lịch khai giảng|#schedule\nTư vấn lộ trình|dialog\nTest đầu vào|#test\nĐiều Khoản & Điều Kiện|/terms\nChính Sách Bảo Mật|/privacy",
			'col_brand_title'  => 'IELTS Checkmate',
			'col_brand'        => "Đội ngũ|#teachers\nLiên hệ|dialog",
			'copyright'        => '© 2026 IELTS Checkmate · Make your move.',
			'bottom_left'      => 'Teacher-led × AI-informed × Band-specific',
			'bottom_right'     => 'Make your move.',
			'zalo_url'         => 'https://zalo.me/562435418985235142',
			'messenger_url'    => 'https://m.me/110441372084396',
			'chat_bubble'      => 'Nhận tư vấn ngay 👋',
		),
		'courses_ui'   => array(
			'kicker'      => 'Courses',
			'title'       => 'Chọn lộ trình theo band mục tiêu',
			'description' => 'Mỗi khóa gắn với đầu vào – đầu ra rõ ràng. Bấm vào khóa để xem chi tiết.',
		),
		'course_detail' => array(
			'core_benefits'         => "Cam kết đầu ra chuẩn xác\nHọc trực tiếp cùng GV 8.0+ IELTS\nMiễn phí tài khoản ICP AI Speaking/Writing\nHọc lại miễn phí nếu chưa đạt đầu ra",
			'anchors'               => "Đối tượng|detail-audience\nMục tiêu đầu ra|detail-outcomes\nLộ trình học|detail-curriculum\nQuyền lợi & ICP|detail-benefits\nLịch khai giảng|detail-schedule\nHọc phí|detail-tuition\nFAQ|detail-faq",
			'promo_label'           => 'Học phí ưu đãi tháng 12',
			'promo_listed_prefix'   => 'Niêm yết:',
			'promo_save_label'      => 'Tiết kiệm ngay',
			'promo_cta_label'       => 'Giữ suất ưu đãi ngay',
			'sidebar_hotline_title' => 'Tư vấn nhanh (8:00 – 21:00)',
			'sidebar_hotlines'      => "Hotline học vụ|1900 6868\nMs. Linh (Tư vấn IELTS)|0988 656 202\nMs. Thảo (Xếp lịch Test)|0946 867 199",
			'sidebar_promise_title' => 'Cam kết chất lượng IELTS Checkmate',
			'sidebar_promise_items' => "Kiểm tra đầu vào chính xác & miễn phí\nHọc thử khách quan tại lớp cùng trình độ\nCam kết đầu ra Zero-risk: Đào tạo lại miễn phí",
			// Chrome / hero
			'missing_message'       => 'Không tìm thấy khóa học.',
			'missing_back'          => '← Quay lại danh sách khóa học',
			'breadcrumb_home'       => 'Trang chủ',
			'breadcrumb_courses'    => 'Khóa học',
			'breadcrumb_back'       => '← Quay lại trang chủ',
			'hero_course_prefix'    => 'Khóa học ',
			'hero_best_seller'      => '★ Khóa Best Seller',
			'hero_review_suffix'    => '+ học viên đã hoàn thành khóa học',
			'hero_cta_consult'      => 'Đăng ký tư vấn khóa học này',
			'hero_cta_placement'    => 'Làm bài test xác định trình độ',
			'summary_title'         => 'Thông tin tóm tắt khóa học',
			'summary_rows'          => "inputBand|Đầu vào:\noutputBand|Mục tiêu đầu ra:\nduration|Thời lượng:\nscheduleDetail|Lịch & giờ học:\nformat|Hình thức học:\nclassSize|Sĩ số lớp:",
			// Section titles: before|mark|after  (placeholders: {shortName})
			'audience_title'        => 'Khóa học này |dành cho ai?|',
			'outcomes_title'        => '|Mục tiêu đầu ra| khóa học',
			'curriculum_title'      => '|Nội dung| chương trình học',
			'benefits_title'        => 'Quyền lợi học viên & |Hệ sinh thái ICP|',
			'schedule_title'        => 'Lịch khai giảng |{shortName}|',
			'tuition_title'         => 'Học phí & |Gói lộ trình ưu đãi|',
			'io_input_label'        => 'Trình độ đầu vào',
			'io_output_label'       => 'Mục tiêu đầu ra',
			'signs_intro'           => '{count} dấu hiệu cho thấy bạn nên đăng ký {name} ngay:',
			'curriculum_lead'       => 'Lộ trình {duration} được chia thành {phases} giai đoạn bám sát năng lực thực tế, tích hợp bài tập trên ICP LMS và thi đánh giá định kỳ.',
			'curriculum_objectives_label' => 'Mục tiêu:',
			'curriculum_content_label'    => 'Nội dung khóa học:',
			'materials_title'       => 'Tài liệu & Giáo trình độc quyền IELTS Checkmate',
			'materials_items'       => "Biên soạn chuyên sâu bởi đội ngũ R&D 8.5+ IELTS\nCập nhật đề thi thật & xu hướng ra đề mới nhất 2026\nCá nhân hóa bài tập bổ trợ theo điểm yếu học viên\nĐồng bộ 100% học liệu & ghi chú trên ICP LMS",
			'benefits_cards'        => "8.0+|mint|Giảng viên 8.0+ IELTS|Giàu kinh nghiệm thực chiến, theo sát từng học viên và sửa lỗi trực tiếp ngay trong lớp Zoom.\nAI|coral|AI Speaking theo âm vị|Chấm điểm phát âm IPA, trọng âm, ngữ điệu và độ trôi chảy 24/7 giúp luyện nói tự tin mỗi ngày.\nWR|mint|Chấm chữa Writing chi tiết|Kết hợp AI gợi ý nhanh và Giảng viên chấm chữa sâu từng luận điểm theo 4 tiêu chí IELTS.\nLMS|mint|ICP LMS lưu trữ tập trung|Lưu toàn bộ video record buổi học, bài tập về nhà, nhận xét và biểu đồ tiến bộ rõ ràng.\nCBT|mint|IELTS Virtual Test Room|Phòng thi thử mô phỏng chuẩn giao diện thi máy tính thật, đồng bộ thời gian giúp quen áp lực.\n✓|forest|Cam kết đầu ra văn bản|Bảo vệ quyền lợi học viên tối đa với chính sách học lại & phụ đạo miễn phí nếu chưa đạt Band.",
			'info_table_title'      => 'Thông tin chuẩn hóa lớp học IELTS Checkmate 2026–2027',
			'info_table_rows'       => "Hình thức học|{format}\nSĩ số tối ưu|{classSize} (Tương tác cao, giảng viên kèm sát từng học viên)\nThi thử định kỳ|Không giới hạn trên phòng thi IELTS Virtual Test Room\nChấm bài thực hành|Giảng viên chuyên môn 8.0+ kết hợp công nghệ AI Speaking & AI Writing",
			'schedule_chip'         => 'Tháng 12/2026 & 01/2027',
			'schedule_register_cta' => 'Đăng ký lớp này',
			'tuition_standard_pack' => 'Gói Tiêu Chuẩn (1 khóa)',
			'tuition_standard_per'  => '/ trọn khóa {duration}',
			'tuition_standard_items'=> "Học trực tiếp Zoom ({classSize})\nTài khoản ICP LMS + AI Speaking/Writing\nTrọn bộ giáo trình & Video Record HD\nThi thử Virtual Test Room không giới hạn",
			'tuition_standard_cta'  => 'Đăng ký gói tiêu chuẩn',
			'tuition_standard_select'=> 'Gói Tiêu Chuẩn — {name}',
			'tuition_combo_ribbon'  => 'Tiết kiệm nhất',
			'tuition_combo_pack'    => 'Gói Combo Lộ Trình',
			'tuition_combo_title'   => '{name} + {nextShort}',
			'tuition_combo_hint'    => 'Ưu đãi ghép lộ trình liên tiếp',
			'tuition_combo_discount'=> 'Giảm thêm 15%',
			'tuition_combo_items'   => "Toàn bộ quyền lợi của Gói Tiêu Chuẩn\n{comboSavings}\nTặng tài khoản luyện đề VIP Virtual Test Room 12 tháng\nBảo lưu linh hoạt & Cam kết đầu ra toàn lộ trình",
			'tuition_combo_cta'     => 'Nhận báo giá Combo ưu đãi 15%',
			'tuition_combo_select'  => 'Gói Combo Lộ Trình ({name} + {nextName})',
			'tuition_next_fallback' => 'chặng tiếp theo',
			// Main form
			'form_kicker'           => 'Đăng ký giữ suất ưu đãi',
			'form_title'            => 'Đăng ký tư vấn khóa {name}',
			'form_description'      => 'Chuyên viên IELTS Checkmate sẽ gửi giáo trình mẫu, lịch test đầu vào miễn phí và giữ mức học phí ưu đãi {promoPrice} cho bạn.',
			'form_success_title'    => 'Đã tiếp nhận yêu cầu tư vấn!',
			'form_success_body'     => 'Đội ngũ học thuật sẽ liên hệ qua Zalo/SĐT trong vòng 2 giờ làm việc.',
			'form_label_name'       => 'Họ và tên *',
			'form_placeholder_name' => 'Nhập họ tên của bạn',
			'form_label_phone'      => 'Số điện thoại / Zalo *',
			'form_placeholder_phone'=> '09xx xxx xxx',
			'form_label_course'     => 'Khóa học đang chọn',
			'form_label_class'      => 'Mã lớp / Gói ưu đãi mong muốn',
			'form_placeholder_class'=> 'VD: {code} hoặc Gói Combo',
			'form_label_note'       => 'Ghi chú thêm (Thời gian muốn học thử, câu hỏi riêng...)',
			'form_placeholder_note' => 'VD: Em muốn học thử tối thứ 4 tuần này...',
			'form_submit'           => 'Hoàn tất đăng ký tư vấn & Nhận ưu đãi',
			'form_submitting'       => 'Đang gửi...',
			'form_validation'       => 'Vui lòng nhập đầy đủ Họ tên và Số điện thoại liên hệ.',
			'form_toast_success'    => 'Cảm ơn {person}! Chuyên viên IELTS Checkmate đã nhận yêu cầu tư vấn khóa {name} và sẽ gọi lại số {phone} trong 15 phút.',
			'form_toast_error'      => 'Không gửi được yêu cầu. Vui lòng thử lại!',
			'toast_class_selected'  => 'Đã chọn sẵn mã lớp {code} trong form đăng ký!',
			'toast_package_selected'=> 'Đã chọn {label}. Vui lòng điền SĐT để nhận báo giá!',
			// Sidebar form
			'sidebar_title'         => 'Đăng ký học thử miễn phí',
			'sidebar_badge'         => 'Online',
			'sidebar_course_prefix' => 'Khóa:',
			'sidebar_placeholder_name'  => 'Họ và tên *',
			'sidebar_placeholder_phone' => 'Số điện thoại liên hệ *',
			'sidebar_placeholder_note'  => 'Ghi chú thêm (VD: thời gian học thử)',
			'sidebar_submit'        => 'Đăng ký tư vấn — Trải nghiệm học thử',
			'sidebar_submitting'    => 'Đang gửi...',
			'sidebar_placement_cta' => 'Kiểm tra trình độ đầu vào',
			'sidebar_success_title' => 'Đã gửi yêu cầu!',
			'sidebar_success_body'  => 'Chúng tôi sẽ liên hệ sớm.',
			'faq_title'             => 'Câu hỏi thường gặp',
			'related_kicker'        => 'Gợi ý lộ trình nối tiếp',
			'related_title'         => 'Các khóa học liên quan & Chặng tiếp theo',
			'related_view_all'      => 'Xem tất cả {count} khóa →',
			'related_next_badge'    => 'Chặng tiếp theo gợi ý',
			'related_detail_cta'    => 'Xem chi tiết →',
			'faqs'                  => "Học phí các khóa học tại IELTS Checkmate có phát sinh thêm chi phí tài liệu hay nền tảng ICP không?\n---\nKhông. Toàn bộ học phí ưu đãi đã bao gồm giáo trình điện tử độc quyền, tài khoản sử dụng hệ thống ICP LMS, công cụ luyện tập AI Speaking/Writing và quyền truy cập phòng thi thử IELTS Virtual Test Room trong suốt thời gian học.\n===\nIELTS Checkmate có cam kết đầu ra cho các khóa học Online không?\n---\nCó. Với học viên hoàn thành đúng lộ trình (đi học đầy đủ ≥ 90% số buổi và hoàn thành bài tập trên ICP), nếu chưa đạt điểm mục tiêu đầu ra, IELTS Checkmate sẽ phân tích nguyên nhân chi tiết và tài trợ hoàn toàn học phí học lại / bổ trợ 1-1 cho đến khi đạt Band cam kết.\n===\nHọc viên có được kiểm tra trình độ đầu vào và học thử trước khi đăng ký chính thức không?\n---\nHoàn toàn được. Trước khi xếp lớp, bạn sẽ làm bài đánh giá năng lực 4 kỹ năng miễn phí và được tham gia trải nghiệm học thử tại lớp có cùng trình độ đang diễn ra để cảm nhận thực tế phương pháp giảng dạy và nền tảng ICP.\n===\nNếu bận đột xuất phải nghỉ 1 buổi học Zoom thì có bị mất kiến thức không?\n---\nMọi buổi học trực tiếp qua Zoom đều được ghi hình tự động (HD Record) và đồng bộ ngay lên tài khoản ICP LMS của bạn kèm slide, ghi chú của giảng viên (In-class Notes) và bài tập tương ứng. Bạn có thể xem lại bất cứ lúc nào và đặt câu hỏi trực tiếp cho giảng viên.",
		),
		'consult'       => array(
			'mini_label'          => 'IELTS CHECKMATE',
			'title_line1'         => 'Tư vấn',
			'title_line2'         => 'chương trình học',
			'description'         => 'Bạn để lại thông tin, Checkmate sẽ liên hệ tư vấn lộ trình phù hợp ngay nhé.',
			'badges'              => "✓ Miễn phí\n✓ Không ràng buộc\n✓ Phản hồi trong 24h",
			'submit_label'        => 'Liên hệ ngay',
			'submitting_label'    => 'Đang gửi...',
			'note'                => 'Thông tin của bạn chỉ được sử dụng để liên hệ tư vấn chương trình học.',
			'time_slots'          => "9h - 11h sáng\n11h - 13h\n14h - 16h\n16h - 18h\n19h - 21h",
			'placeholder_name'    => 'Nhập họ và tên',
			'placeholder_phone'   => '+84',
			'placeholder_email'   => 'Nhập địa chỉ email',
			'placeholder_message' => "Bạn có câu hỏi gì?\n• Hãy cho Checkmate biết trình độ hiện tại của bạn?\n• Mục tiêu mong muốn",
		),
		'terms'         => array(
			'title'          => 'ĐIỀU KHOẢN SỬ DỤNG DỊCH VỤ IELTS Checkmate',
			'updated_prefix' => 'Cập nhật lần cuối:',
			'updated_date'   => '26/10/2025',
			'intro'          => 'Chào mừng bạn đến với IELTS Checkmate. Các Điều khoản Sử dụng này (sau đây gọi là "Điều khoản") quy định việc truy cập và sử dụng dịch vụ của IELTS Checkmate. Vui lòng đọc kỹ trước khi sử dụng.',
			'body_html'      => $terms_body_html,
		),
		'privacy'       => array(
			'title'          => 'CHÍNH SÁCH BẢO MẬT CỦA IELTS Checkmate',
			'updated_prefix' => 'Cập nhật lần cuối:',
			'updated_date'   => '26/10/2025',
			'intro'          => 'IELTS Checkmate cam kết bảo vệ quyền riêng tư và thông tin cá nhân của người dùng. Chính sách này mô tả cách chúng tôi thu thập, sử dụng, bảo mật và chia sẻ thông tin khi bạn sử dụng dịch vụ của chúng tôi.',
			'body_html'      => $privacy_body_html,
		),
	);
}

/**
 * Get merged settings.
 *
 * @return array
 */
function cm_content_get_settings() {
	$saved = get_option( 'checkmate_content_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$defaults = cm_content_settings_defaults();
	$out      = $defaults;

	foreach ( $defaults as $section => $fields ) {
		if ( ! isset( $saved[ $section ] ) || ! is_array( $saved[ $section ] ) ) {
			continue;
		}
		$out[ $section ] = array_merge( $fields, $saved[ $section ] );
	}

	return $out;
}

/**
 * Parse lines "a|b|c" into arrays.
 *
 * @param string $raw Raw textarea.
 * @param int    $min_parts Minimum parts.
 * @return array[]
 */
function cm_content_parse_pipe_lines( $raw, $min_parts = 1 ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $raw );
	$out   = array();
	foreach ( $lines as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$parts = array_map( 'trim', explode( '|', $line ) );
		if ( count( $parts ) < $min_parts ) {
			continue;
		}
		$out[] = $parts;
	}
	return $out;
}

/**
 * Media URL from attachment ID.
 *
 * @param int|string $id Attachment ID.
 * @return string
 */
function cm_content_media_url( $id ) {
	$id = absint( $id );
	if ( ! $id ) {
		return '';
	}
	$url = wp_get_attachment_image_url( $id, 'full' );
	return $url ? $url : '';
}
