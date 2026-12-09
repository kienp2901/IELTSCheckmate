export type CourseGroup = 'ielts' | 'core'

export type CurriculumSection = {
  title: string
  bodyHtml: string
}

export type CurriculumModule = {
  phase: string
  sessions: string
  /** Rich HTML for "Mục tiêu" */
  objectivesHtml?: string
  /** Nested accordions under "Nội dung khóa học" */
  sections?: CurriculumSection[]
  /** @deprecated Prefer objectivesHtml */
  focus?: string[]
  /** @deprecated Prefer sections */
  icpActivity?: string
  /** @deprecated Prefer sections */
  assessment?: string
}

function escapeHtml(text: string): string {
  return text
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
}

/** Normalize legacy focus/icp/assessment into rich-text curriculum shape. */
export function normalizeCurriculumModule(mod: CurriculumModule): CurriculumModule & {
  objectivesHtml: string
  sections: CurriculumSection[]
} {
  let objectivesHtml = (mod.objectivesHtml || "").trim()
  if (!objectivesHtml && mod.focus?.length) {
    const items = mod.focus
      .map((item) => item.trim())
      .filter(Boolean)
      .map((item) => `<li>${escapeHtml(item)}</li>`)
    if (items.length) objectivesHtml = `<ul>${items.join("")}</ul>`
  }

  let sections = (mod.sections || [])
    .map((sec) => ({
      title: (sec.title || "").trim(),
      bodyHtml: (sec.bodyHtml || "").trim(),
    }))
    .filter((sec) => sec.title || sec.bodyHtml)

  if (!sections.length) {
    if (mod.icpActivity?.trim()) {
      sections.push({
        title: "Hoạt động trên nền tảng ICP",
        bodyHtml: `<p>${escapeHtml(mod.icpActivity.trim())}</p>`,
      })
    }
    if (mod.assessment?.trim()) {
      sections.push({
        title: "Bài đánh giá giai đoạn",
        bodyHtml: `<p>${escapeHtml(mod.assessment.trim())}</p>`,
      })
    }
  }

  return {
    ...mod,
    objectivesHtml,
    sections,
  }
}

export type CourseSchedule = {
  code: string
  days: string
  time: string
  startDate: string
  seats: string
  status: string
}

export type SkillOutcome = {
  skill: string
  badge: string
  color: string
  points: string[]
}

export type Course = {
  id: string
  group: CourseGroup
  groupLabel: string
  name: string
  shortName: string
  bandRange: string
  inputBand: string
  outputBand: string
  isBestSeller?: boolean
  rating: string
  reviewCount: number
  duration: string
  scheduleDetail: string
  classSize: string
  format: string
  originalPrice: string
  promoPrice: string
  promoLabel?: string
  shortPromoPrice: string
  comboSavings: string
  nextCourseId: string
  tagline: string
  targetAudience: string
  signsToJoin: string[]
  outcomeType: 'list' | 'skills'
  outcomeIntro: string
  outcomes?: string[]
  skillOutcomes?: SkillOutcome[]
  cardHighlights: string[]
  curriculum: CurriculumModule[]
  schedules: CourseSchedule[]
  pillLabel?: string
  coverUrl?: string
}

export const COURSES: Course[] = [
  {
    "id": "ielts-foundation",
    "group": "ielts",
    "groupLabel": "Luyện thi IELTS",
    "name": "IELTS Foundation",
    "shortName": "Foundation",
    "bandRange": "Band 0 – 2.5",
    "inputBand": "0 – Mất gốc",
    "outputBand": "2.5 IELTS",
    "isBestSeller": false,
    "rating": "5.0",
    "reviewCount": 418,
    "duration": "24 buổi (8 tuần)",
    "scheduleDetail": "3 buổi/tuần • 90 phút/buổi (Tổng 36 giờ)",
    "classSize": "8–12 học viên",
    "format": "Online trực tiếp qua Zoom + Nền tảng ICP LMS",
    "originalPrice": "3.900.000đ",
    "promoPrice": "3.290.000đ",
    "shortPromoPrice": "3.29tr",
    "comboSavings": "Giảm thêm 15% khi đăng ký Combo Foundation + Sprint",
    "nextCourseId": "ielts-sprint",
    "tagline": "Xây dựng lại nền tảng từ vựng, ngữ pháp và phát âm cốt lõi cho người mới bắt đầu từ con số 0.",
    "targetAudience": "Người học hoàn toàn chưa có nền tảng tiếng Anh. Người học mất gốc tiếng Anh, hoặc mất căn bản IELTS do mới bắt đầu quá trình luyện thi. Người học cần bắt đầu lại từ đầu để xây dựng nền tảng tiếng Anh vững chắc trước khi tiến xa hơn vào việc chuẩn bị cho kỳ thi IELTS.",
    "signsToJoin": [
      "Bạn đã bỏ tiếng Anh nhiều năm, gần như quên hết các thì cơ bản và từ vựng thông dụng.",
      "Bạn nghe không bắt được từ khóa và lúng túng khi cần diễn đạt một câu tiếng Anh đơn giản.",
      "Bạn muốn có lộ trình bài bản ngay từ ngày đầu để không học lan man, hướng tới thi IELTS lâu dài."
    ],
    "outcomeType": "list",
    "outcomeIntro": "Khóa học IELTS cho người mới bắt đầu được thiết kế để giúp học viên có nền tảng từ vựng – ngữ pháp – phát âm để diễn tả cơ bản các ý tưởng của mình và đọc/nghe hiểu được ý chính.",
    "outcomes": [
      "Xây dựng nền tảng từ vựng cốt lõi theo các chủ đề đời sống quen thuộc để giao tiếp và đọc hiểu cơ bản.",
      "Nắm vững các chủ điểm ngữ pháp nền tảng (từ loại, các thì cơ bản, trật tự câu đơn) để diễn đạt ý tưởng rõ ràng.",
      "Định hình và luyện tập phát âm chuẩn bảng âm IPA, khắc phục lỗi nuốt âm cuối và nói rời rạc.",
      "Hình thành kỹ năng nghe và đọc hiểu ý chính các đoạn hội thoại, văn bản ngắn chuẩn bị cho chặng IELTS Sprint."
    ],
    "cardHighlights": [
      "Xây gốc từ vựng – ngữ pháp – phát âm từ con số 0",
      "Diễn tả cơ bản các ý tưởng mạch lạc",
      "Đọc và nghe hiểu được ý chính đoạn ngắn"
    ],
    "curriculum": [
      {
        "phase": "Giai đoạn 1: Nền tảng Phát âm & Từ vựng cốt lõi",
        "sessions": "8 buổi",
        "focus": [
          "Chuẩn hóa bảng phiên âm quốc tế IPA (Nguyên âm đơn, nguyên âm đôi, phụ âm hay nhầm).",
          "Luyện trọng âm từ và âm cuối (/s/, /z/, /t/, /d/) giúp nghe rõ và nói tròn chữ.",
          "400+ từ vựng chủ đề đời sống: Bản thân, Gia đình, Học tập, Công việc, Sở thích, Thói quen."
        ],
        "icpActivity": "Luyện đọc từ & câu ngắn mỗi ngày trên AI Speaking ICP, chấm điểm độ chuẩn từng âm vị.",
        "assessment": "Mini-test kiểm tra phát âm & vốn từ vựng cuối giai đoạn 1."
      },
      {
        "phase": "Giai đoạn 2: Ngữ pháp câu cơ bản & Ứng dụng diễn đạt",
        "sessions": "8 buổi",
        "focus": [
          "Từ loại tiếng Anh (Danh từ, Động từ, Tính từ, Trạng từ, Giới từ) và hòa hợp Chủ ngữ – Động từ.",
          "4 thì cơ bản thiết yếu: Hiện tại đơn, Hiện tại tiếp diễn, Quá khứ đơn, Tương lai đơn.",
          "Cấu tạo câu đơn đúng trật tự từ, câu so sánh, câu bị động cơ bản và cách đặt câu hỏi."
        ],
        "icpActivity": "Bài tập ghép câu & đặt câu ngắn trên ICP LMS có phản hồi sửa lỗi ngữ pháp tự động.",
        "assessment": "Mid-term Test đánh giá khả năng viết câu và phản xạ ngữ pháp (Buổi 16)."
      },
      {
        "phase": "Giai đoạn 3: Làm quen Nghe/Đọc hiểu ý chính & Thi thử cuối khóa",
        "sessions": "8 buổi",
        "focus": [
          "Kỹ năng nghe bắt từ khóa (Keyword Listening) trong các đoạn hội thoại ngắn hàng ngày.",
          "Kỹ năng đọc lướt nắm ý chính (Skimming cơ bản) với các bài đọc ngắn 150–250 từ.",
          "Thực hành nói giới thiệu bản thân và trả lời câu hỏi ngắn quen thuộc theo định hướng Speaking Part 1."
        ],
        "icpActivity": "Thi thử định chuẩn đầu ra trên hệ thống ICP Virtual Test Room.",
        "assessment": "Final Mock Test cuối khóa (Buổi 24) & Báo cáo năng lực chuyển tiếp lên IELTS Sprint."
      }
    ],
    "schedules": [
      {
        "code": "FD-2612A",
        "days": "Thứ 2 – Thứ 4 – Thứ 6",
        "time": "19:30 – 21:00",
        "startDate": "14/12/2026",
        "seats": "Còn 3 chỗ",
        "status": "soon"
      },
      {
        "code": "FD-2612B",
        "days": "Thứ 3 – Thứ 5 – Thứ 7",
        "time": "20:00 – 21:30",
        "startDate": "22/12/2026",
        "seats": "Còn 5 chỗ",
        "status": "open"
      },
      {
        "code": "FD-2701A",
        "days": "Thứ 2 – Thứ 4 – Thứ 6",
        "time": "18:00 – 19:30",
        "startDate": "06/01/2027",
        "seats": "Mới mở lớp",
        "status": "open"
      }
    ]
  },
  {
    "id": "ielts-sprint",
    "group": "ielts",
    "groupLabel": "Luyện thi IELTS",
    "name": "IELTS Sprint",
    "shortName": "Sprint",
    "bandRange": "Band 2.5 – 3.5",
    "inputBand": "2.5 IELTS (A0/A1)",
    "outputBand": "3.5 IELTS (A2+)",
    "isBestSeller": false,
    "rating": "4.9",
    "reviewCount": 356,
    "duration": "24 buổi (8 tuần)",
    "scheduleDetail": "3 buổi/tuần • 90 phút/buổi (Tổng 36 giờ)",
    "classSize": "8–12 học viên",
    "format": "Online trực tiếp qua Zoom + Nền tảng ICP LMS",
    "originalPrice": "4.500.000đ",
    "promoPrice": "3.890.000đ",
    "shortPromoPrice": "3.89tr",
    "comboSavings": "Giảm thêm 15% khi đăng ký Combo Sprint + Bloom",
    "nextCourseId": "ielts-bloom",
    "tagline": "Tăng tốc từ A0/A1 lên A2+, mở rộng cấu trúc câu đơn/phức/ghép và phát triển đồng đều 4 kỹ năng.",
    "targetAudience": "Những người cần nâng trình độ từ A0/A1 lên A2+ (tương đương 2.5 IELTS), xây dựng nền tảng tiếng Anh vững chắc và làm quen với phương pháp học IELTS. Phát triển đồng đều 4 kỹ năng, sẵn sàng học lên IELTS Bloom.",
    "signsToJoin": [
      "Bạn đã biết từ vựng và ngữ pháp cơ bản nhưng viết câu vẫn ngắn, rời rạc và hay sai thì.",
      "Bạn muốn mở rộng khả năng Paraphrase (viết lại câu theo nhiều cách) để bước vào luyện thi IELTS.",
      "Bạn cần môi trường thực hành giao tiếp linh hoạt kết hợp làm quen format bài thi 4 kỹ năng."
    ],
    "outcomeType": "list",
    "outcomeIntro": "Sau 24 buổi học kết hợp thực hành trên ICP LMS, học viên hoàn thiện 5 năng lực cốt lõi để sẵn sàng lên IELTS Bloom:",
    "outcomes": [
      "Học viên nhận biết cấu trúc và viết được câu đơn, phức, ghép thông dụng trong IELTS.",
      "Học viên mở rộng vốn từ vựng cơ bản theo chủ đề áp dụng được cho kỹ năng Nghe - Nói - Đọc - Viết.",
      "Học viên nắm được cách phát âm chuẩn.",
      "Học viên có thể viết lại câu văn theo nhiều cách.",
      "Học viên có thể giao tiếp linh hoạt trong nhiều tình huống khác nhau trong cuộc sống."
    ],
    "cardHighlights": [
      "Viết thành thạo câu đơn, phức, ghép thông dụng IELTS",
      "Mở rộng từ vựng theo chủ đề cho cả 4 kỹ năng",
      "Viết lại câu đa dạng & giao tiếp linh hoạt"
    ],
    "curriculum": [
      {
        "phase": "Giai đoạn 1: Hệ thống hóa Câu đơn – Ghép – Phức & Paraphrase",
        "sessions": "8 buổi",
        "focus": [
          "Nhận diện và xây dựng câu ghép (FANBOYS), câu phức với mệnh đề quan hệ và mệnh đề trạng ngữ.",
          "Kỹ thuật viết lại câu (Paraphrasing) bằng từ đồng nghĩa, chuyển đổi từ loại và cấu trúc bị động.",
          "Chuẩn hóa phát âm câu, ngữ điệu lên xuống và nối âm cơ bản trong giao tiếp."
        ],
        "icpActivity": "Luyện bài tập viết lại câu và chấm phát âm câu trọn vẹn qua AI Speaking trên ICP.",
        "assessment": "Bài kiểm tra năng lực cấu trúc câu & Paraphrase cuối giai đoạn 1."
      },
      {
        "phase": "Giai đoạn 2: Mở rộng Từ vựng theo chủ đề & Thực hành 4 kỹ năng",
        "sessions": "8 buổi",
        "focus": [
          "Bộ từ vựng 6 chủ đề nền tảng IELTS: Giáo dục, Công nghệ, Môi trường, Du lịch, Sức khỏe, Đô thị.",
          "Nghe hiểu chi tiết thông tin số liệu, địa điểm, hành động trong Listening Section 1.",
          "Đọc hiểu bài văn độ dài 300–450 từ, luyện tập xác định thông tin Đúng/Sai và điền từ."
        ],
        "icpActivity": "Flashcard từ vựng thông minh & bài luyện Nghe/Đọc chấm điểm tự động trên ICP LMS.",
        "assessment": "Mid-term Test đánh giá 4 kỹ năng (Buổi 16)."
      },
      {
        "phase": "Giai đoạn 3: Giao tiếp linh hoạt & Làm quen phương pháp học IELTS",
        "sessions": "8 buổi",
        "focus": [
          "Thực hành giao tiếp phản xạ trong các tình huống thực tế và trả lời mở rộng ý (2–3 câu/ý).",
          "Luyện viết đoạn văn hoàn chỉnh 80–100 từ có câu chủ đề và câu giải thích rõ ràng.",
          "Tổng ôn 4 kỹ năng và hướng dẫn chiến thuật chuẩn bị chuyển tiếp sang IELTS Bloom."
        ],
        "icpActivity": "Luyện nói theo tình huống với AI Speaking & nộp bài đoạn văn nhận feedback chi tiết.",
        "assessment": "Final Mock Test 4 kỹ năng (Buổi 24) chuẩn đầu ra 3.5 IELTS."
      }
    ],
    "schedules": [
      {
        "code": "SP-2612A",
        "days": "Thứ 2 – Thứ 4 – Thứ 6",
        "time": "19:30 – 21:00",
        "startDate": "16/12/2026",
        "seats": "Còn 4 chỗ",
        "status": "soon"
      },
      {
        "code": "SP-2612B",
        "days": "Thứ 3 – Thứ 5 – Thứ 7",
        "time": "18:00 – 19:30",
        "startDate": "24/12/2026",
        "seats": "Còn 6 chỗ",
        "status": "open"
      },
      {
        "code": "SP-2701A",
        "days": "Thứ 2 – Thứ 4 – Thứ 6",
        "time": "20:00 – 21:30",
        "startDate": "08/01/2027",
        "seats": "Mới mở lớp",
        "status": "open"
      }
    ]
  },
  {
    "id": "ielts-bloom",
    "group": "ielts",
    "groupLabel": "Luyện thi IELTS",
    "name": "IELTS Bloom",
    "shortName": "Bloom",
    "bandRange": "Band 3.5 – 4.5",
    "inputBand": "3.5 – 4.0 IELTS",
    "outputBand": "4.5 IELTS",
    "isBestSeller": false,
    "rating": "4.9",
    "reviewCount": 492,
    "duration": "26 buổi (9 tuần)",
    "scheduleDetail": "3 buổi/tuần • 90 phút/buổi (Tổng 39 giờ)",
    "classSize": "8–10 học viên",
    "format": "Online trực tiếp qua Zoom + Nền tảng ICP LMS",
    "originalPrice": "5.400.000đ",
    "promoPrice": "4.690.000đ",
    "shortPromoPrice": "4.69tr",
    "comboSavings": "Giảm thêm 15% khi đăng ký Combo Bloom + Intensive",
    "nextCourseId": "ielts-intensive",
    "tagline": "Lấp lỗ hổng kiến thức cơ bản, làm chủ ngữ pháp trọng tâm IELTS và xử lý các dạng bài thi phổ biến.",
    "targetAudience": "Khóa luyện thi IELTS Bloom điểm đầu ra IELTS 4.5 dành cho học viên đang có trình độ 4.0 IELTS trở xuống hoặc bị yếu, hổng kiến thức tiếng Anh cơ bản.",
    "signsToJoin": [
      "Bạn đang ở ngưỡng dưới 4.0 IELTS, hiểu sơ lược tiếng Anh nhưng kiến thức bị hổng từng mảng.",
      "Bạn chưa quen với các dạng câu hỏi trong bài thi IELTS Reading và Listening thật.",
      "Bạn viết đoạn văn còn bí ý, nói Speaking Part 1 và Part 2 thường ngập ngừng, trả lời cụt."
    ],
    "outcomeType": "list",
    "outcomeIntro": "Tập trung xây dựng chắc chắn nhóm Kỹ năng ngôn ngữ trọng tâm phục vụ trực tiếp bài thi IELTS 4.5:",
    "outcomes": [
      "Ngữ pháp trọng tâm dùng trong bài thi IELTS.",
      "Luyện tập kỹ năng nghe đọc nền tảng và cách xử lý các dạng câu hỏi thường gặp.",
      "Luyện tập kỹ năng viết câu và các kỹ thuật phát triển đoạn văn.",
      "Luyện tập kỹ năng trả lời câu hỏi Part 1, 2 về các chủ đề quen thuộc trong phần thi nói."
    ],
    "cardHighlights": [
      "Nắm chắc ngữ pháp trọng tâm bài thi IELTS",
      "Xử lý dạng câu hỏi Listening & Reading thường gặp",
      "Kỹ thuật phát triển đoạn văn & Speaking Part 1, 2"
    ],
    "curriculum": [
      {
        "phase": "Giai đoạn 1: Ngữ pháp trọng tâm IELTS & Kỹ năng Nghe/Đọc nền tảng",
        "sessions": "9 buổi",
        "focus": [
          "Hệ thống ngữ pháp ứng dụng cao trong IELTS: Mệnh đề quan hệ, Câu điều kiện, Bị động học thuật, Mệnh đề danh từ.",
          "Listening: Chiến thuật bắt Distractors (bẫy thông tin), xử lý dạng Form/Note Completion và Multiple Choice cơ bản.",
          "Reading: Kỹ thuật Skimming & Scanning định vị thông tin, xử lý dạng Gap-filling và True/False/Not Given."
        ],
        "icpActivity": "Thực hành bộ đề Listening/Reading phân theo dạng câu hỏi trên ICP LMS kèm giải thích chi tiết.",
        "assessment": "Kiểm tra tiến độ Listening & Reading cuối giai đoạn 1."
      },
      {
        "phase": "Giai đoạn 2: Kỹ thuật viết câu học thuật & Phát triển đoạn văn",
        "sessions": "9 buổi",
        "focus": [
          "Chuyển đổi ngôn ngữ văn nói sang văn viết học thuật chuẩn IELTS Writing.",
          "Cấu trúc một đoạn văn chuẩn (Topic Sentence → Explanation → Example) theo mô hình P-E-E.",
          "Làm quen ngôn ngữ mô tả số liệu, xu hướng tăng/giảm nền tảng cho Writing Task 1."
        ],
        "icpActivity": "Nộp đoạn văn hàng tuần trên ICP để AI Writing & Giảng viên sửa từng lỗi diễn đạt.",
        "assessment": "Mid-term Test đánh giá toàn diện 4 kỹ năng (Buổi 18)."
      },
      {
        "phase": "Giai đoạn 3: Speaking Part 1, 2 chủ đề quen thuộc & Thực chiến đề chuẩn",
        "sessions": "8 buổi",
        "focus": [
          "Công thức mở rộng câu trả lời Speaking Part 1 tự nhiên, tránh trả lời Yes/No ngắn ngủn.",
          "Phương pháp lập dàn ý nhanh 1 phút cho Cue Card Speaking Part 2 về Người, Địa điểm, Đồ vật, Sự kiện.",
          "Giải đề tổng hợp 4 kỹ năng độ khó chuẩn đầu ra Band 4.5."
        ],
        "icpActivity": "Luyện ghi âm Speaking Part 1 & 2 trên AI Speaking ICP, cải thiện trôi chảy và phát âm.",
        "assessment": "Final Mock Test 4 kỹ năng (Buổi 26) trên Virtual Test Room."
      }
    ],
    "schedules": [
      {
        "code": "BL-2612A",
        "days": "Thứ 2 – Thứ 4 – Thứ 6",
        "time": "19:30 – 21:00",
        "startDate": "18/12/2026",
        "seats": "Còn 2 chỗ",
        "status": "hot"
      },
      {
        "code": "BL-2612B",
        "days": "Thứ 3 – Thứ 5 – Thứ 7",
        "time": "20:00 – 21:30",
        "startDate": "26/12/2026",
        "seats": "Còn 5 chỗ",
        "status": "open"
      },
      {
        "code": "BL-2701A",
        "days": "Thứ 2 – Thứ 4 – Thứ 6",
        "time": "18:00 – 19:30",
        "startDate": "11/01/2027",
        "seats": "Mới mở lớp",
        "status": "open"
      }
    ]
  },
  {
    "id": "ielts-intensive",
    "group": "ielts",
    "groupLabel": "Luyện thi IELTS",
    "name": "IELTS Intensive",
    "shortName": "Intensive",
    "bandRange": "Band 4.5 – 5.5",
    "inputBand": "4.0 – 4.5 IELTS",
    "outputBand": "5.5 IELTS mỗi kỹ năng",
    "isBestSeller": false,
    "rating": "5.0",
    "reviewCount": 624,
    "duration": "28 buổi (10 tuần)",
    "scheduleDetail": "3 buổi/tuần • 90 phút/buổi (Tổng 42 giờ)",
    "classSize": "8–10 học viên",
    "format": "Online trực tiếp qua Zoom + Nền tảng ICP LMS",
    "originalPrice": "6.800.000đ",
    "promoPrice": "5.890.000đ",
    "shortPromoPrice": "5.89tr",
    "comboSavings": "Giảm thêm 15% khi đăng ký Combo Intensive + Checkmate (4.5 → 6.5+)",
    "nextCourseId": "ielts-checkmate",
    "tagline": "Chuẩn hóa lỗi sai ngữ pháp/từ vựng/phát âm, làm chủ trọn vẹn Writing Task 1-2 và đạt đều 5.5 cả 4 kỹ năng.",
    "targetAudience": "Dành cho học viên đang có trình độ 4.0 – 4.5 IELTS, có thể sử dụng tiếng Anh cho học tập công việc nhưng thường xuyên mắc lỗi ngữ pháp, từ vựng và phát âm.",
    "signsToJoin": [
      "Bạn đã dùng được tiếng Anh trong học tập/công việc nhưng liên tục bị trừ điểm vì lỗi ngữ pháp, dùng từ sai ngữ cảnh.",
      "Bạn chưa nắm rõ bố cục chuẩn bài viết Writing Task 1 (≥150 từ) và Task 2 (≥250 từ).",
      "Bạn thường bị ngắt quãng, bí ý tưởng khi nói Speaking và cần vượt mốc an toàn 5.5 mỗi kỹ năng."
    ],
    "outcomeType": "skills",
    "outcomeIntro": "Học viên đạt mức 5.5 ở mỗi kỹ năng. Cụ thể mục tiêu đầu ra đo lường chi tiết từng kỹ năng như sau:",
    "skillOutcomes": [
      {
        "skill": "Listening",
        "badge": "Tối thiểu 18/40 câu",
        "color": "emerald",
        "points": [
          "Đạt tối thiểu 18/40 câu trong bài thi có độ khó tương đương bài thi thật."
        ]
      },
      {
        "skill": "Reading",
        "badge": "Tối thiểu 19/40 câu",
        "color": "forest",
        "points": [
          "Đạt tối thiểu 19/40 câu trong bài thi có độ khó tương đương bài thi thật."
        ]
      },
      {
        "skill": "Writing",
        "badge": "Task 1 ≥ 150 từ • Task 2 ≥ 250 từ",
        "color": "coral",
        "points": [
          "Lý thuyết và thực hành viết câu đơn, phức, ghép trong bài IELTS Writing.",
          "Phương pháp viết bài IELTS Writing Task 1 dài tối thiểu 150 từ, bao gồm đầy đủ các phần cần thiết (mở bài, tổng quan, thân bài). Kỹ thuật lựa chọn thông tin và mô tả thay đổi.",
          "Phương pháp viết bài IELTS Writing Task 2 tối thiểu 250 từ với cấu trúc đủ mở bài, các đoạn thân bài, kết bài. Có thể phát triển luận điểm với đủ phần diễn giải và liên kết."
        ]
      },
      {
        "skill": "Speaking",
        "badge": "Mạch lạc & Hạn chế ngắt quãng",
        "color": "teal",
        "points": [
          "Lý thuyết và thực hành các cấu trúc trả lời câu hỏi, phương pháp lấy ý tưởng cho câu trả lời.",
          "Phối hợp các cấu trúc ngữ pháp trình độ trung cấp cho bài trả lời.",
          "Phương pháp hạn chế quãng ngắt trong khi nói."
        ]
      }
    ],
    "cardHighlights": [
      "Listening ≥ 18/40 & Reading ≥ 19/40 đề chuẩn thi thật",
      "Thành thạo bố cục Writing Task 1 (≥150 từ) & Task 2 (≥250 từ)",
      "Speaking phối hợp ngữ pháp trung cấp, giảm quãng ngắt"
    ],
    "curriculum": [
      {
        "phase": "Giai đoạn 1: Khắc phục lỗi cốt lõi & Nền tảng Writing Câu – Đoạn",
        "sessions": "7 buổi",
        "focus": [
          "Chẩn đoán và loại bỏ các lỗi sai ngữ pháp, từ vựng và phát âm phổ biến ở Band 4.5.",
          "Lý thuyết và thực hành kết hợp câu đơn, phức, ghép mạch lạc trong văn viết IELTS.",
          "Chiến thuật xử lý Listening Section 1–2 và Reading Passage 1 chính xác cao."
        ],
        "icpActivity": "Chấm chữa bài tập ngữ pháp ngữ cảnh & luyện phát âm sửa lỗi cá nhân hóa trên ICP.",
        "assessment": "Mini Mock Test Listening & Reading (Mục tiêu ≥ 16/40)."
      },
      {
        "phase": "Giai đoạn 2: Làm chủ IELTS Writing Task 1 & Speaking lấy ý tưởng",
        "sessions": "7 buổi",
        "focus": [
          "Cấu trúc bài Writing Task 1 chuẩn ≥ 150 từ: Mở bài (Paraphrase), Tổng quan (Overview), 2 đoạn Thân bài.",
          "Kỹ thuật chọn lọc số liệu nổi bật và ngôn ngữ mô tả sự thay đổi (Line, Bar, Pie, Table).",
          "Speaking: Phương pháp phát triển ý tưởng nhanh (Brainstorming) và cấu trúc trả lời có tổ chức."
        ],
        "icpActivity": "Nộp 4 bài Writing Task 1 chấm chi tiết bởi Giảng viên + AI Writing trên ICP.",
        "assessment": "Mid-term Test 4 kỹ năng (Buổi 14) đo lường mức tiến bộ giữa khóa."
      },
      {
        "phase": "Giai đoạn 3: Làm chủ IELTS Writing Task 2 & Tăng tốc Đọc – Nghe",
        "sessions": "7 buổi",
        "focus": [
          "Phương pháp viết bài IELTS Writing Task 2 chuẩn ≥ 250 từ (Opinion, Discussion, Problem-Solution).",
          "Triển khai luận điểm đầy đủ phần diễn giải (Explanation), ví dụ và từ nối liên kết tự nhiên.",
          "Listening Section 3 & Reading Passage 2: Kỹ năng xử lý Multiple Choice và Matching Headings."
        ],
        "icpActivity": "Chấm chữa Writing Task 2 chi tiết theo 4 tiêu chí + Luyện Speaking hạn chế ngập ngừng.",
        "assessment": "Bài kiểm tra Writing Task 1 + 2 bấm giờ 60 phút."
      },
      {
        "phase": "Giai đoạn 4: Tổng ôn Speaking trung cấp & Luyện đề chuẩn thi thật",
        "sessions": "7 buổi",
        "focus": [
          "Speaking: Phối hợp linh hoạt ngữ pháp trình độ trung cấp và kỹ thuật dùng Filler tự nhiên hạn chế quãng ngắt.",
          "Giải trọn bộ đề thi thử Listening (mục tiêu ≥ 18/40) và Reading (mục tiêu ≥ 19/40) áp lực thời gian thật.",
          "Chữa lỗi chuyên sâu cá nhân hóa trước khi kết thúc khóa học."
        ],
        "icpActivity": "Thi thử Full 4 kỹ năng trên IELTS Virtual Test Room mô phỏng thi máy tính.",
        "assessment": "Final Mock Test 4 kỹ năng (Buổi 28) đánh giá đầu ra 5.5 đồng đều."
      }
    ],
    "schedules": [
      {
        "code": "IN-2612A",
        "days": "Thứ 2 – Thứ 4 – Thứ 6",
        "time": "19:30 – 21:00",
        "startDate": "15/12/2026",
        "seats": "Còn 2 chỗ",
        "status": "hot"
      },
      {
        "code": "IN-2612B",
        "days": "Thứ 3 – Thứ 5 – Thứ 7",
        "time": "19:30 – 21:00",
        "startDate": "23/12/2026",
        "seats": "Còn 4 chỗ",
        "status": "soon"
      },
      {
        "code": "IN-2701A",
        "days": "Thứ 2 – Thứ 4 – Thứ 6",
        "time": "20:00 – 21:30",
        "startDate": "07/01/2027",
        "seats": "Còn 7 chỗ",
        "status": "open"
      },
      {
        "code": "IN-2701B",
        "days": "Thứ 7 – Chủ Nhật (Cấp tốc)",
        "time": "09:00 – 11:15",
        "startDate": "16/01/2027",
        "seats": "Mới mở lớp",
        "status": "open"
      }
    ]
  },
  {
    "id": "ielts-checkmate",
    "group": "ielts",
    "groupLabel": "Luyện thi IELTS",
    "name": "IELTS Checkmate",
    "shortName": "Checkmate",
    "bandRange": "Band 5.5 – 6.5",
    "inputBand": "5.5 Overall (không kỹ năng < 5.0)",
    "outputBand": "6.5 IELTS mỗi kỹ năng (Cam kết văn bản)",
    "isBestSeller": true,
    "rating": "5.0",
    "reviewCount": 845,
    "duration": "30 buổi (10 tuần)",
    "scheduleDetail": "3 buổi/tuần • 90 phút/buổi (Tổng 45 giờ)",
    "classSize": "6–8 học viên",
    "format": "Online trực tiếp qua Zoom + Nền tảng ICP LMS (Kèm 1-1)",
    "originalPrice": "8.500.000đ",
    "promoPrice": "7.490.000đ",
    "shortPromoPrice": "7.49tr",
    "comboSavings": "Tặng kèm gói luyện đề VIP Virtual Test Room & 10 lượt chấm Writing chuyên sâu",
    "nextCourseId": "core-pronunciation",
    "tagline": "Khóa học chủ lực Best Seller — Bứt phá tư duy học thuật, nâng chuẩn 4 kỹ năng lên 6.5+ có cam kết văn bản.",
    "targetAudience": "Dành cho học viên đang ở mức điểm 5.5 IELTS Overall, không kỹ năng nào dưới band điểm 5.0.",
    "signsToJoin": [
      "Bạn đang ở mức 5.5 Overall nhưng bị \"chững Band\", khó bứt phá lên 6.5 đặc biệt ở Writing và Speaking.",
      "Bạn cần mục tiêu 6.5+ chắc chắn để xét tuyển Đại học, tốt nghiệp, du học hoặc thăng tiến sự nghiệp.",
      "Bạn muốn lớp sĩ số siêu nhỏ (6–8 học viên) để được giảng viên 8.0+ sửa bài sâu từng tiêu chí và có cam kết bằng văn bản."
    ],
    "outcomeType": "skills",
    "outcomeIntro": "Học viên đạt mức 6.5 ở mỗi kỹ năng (Cam kết đầu ra 6.5+ bằng văn bản). Cụ thể chi tiết từng kỹ năng:",
    "skillOutcomes": [
      {
        "skill": "Listening",
        "badge": "Tối thiểu 27/40 câu",
        "color": "emerald",
        "points": [
          "Đạt tối thiểu 27/40 câu trong bài thi có độ khó tương đương bài thi thật."
        ]
      },
      {
        "skill": "Reading",
        "badge": "Tối thiểu 27/40 câu",
        "color": "forest",
        "points": [
          "Đạt tối thiểu 27/40 câu trong bài thi có độ khó tương đương bài thi thật."
        ]
      },
      {
        "skill": "Writing",
        "badge": "Task 1 ≥ 150 từ • Task 2 ≥ 250 từ (Band 6.5)",
        "color": "coral",
        "points": [
          "Phương pháp sử dụng và phối hợp các cấu trúc câu đơn, phức, ghép để diễn đạt và triển khai ý mạch lạc.",
          "Phương pháp dùng từ phù hợp với mục đích và chủ đề bài viết. Cấu tạo từ và các nhóm từ quan trọng.",
          "Phương pháp viết bài IELTS Writing Task 1 dài tối thiểu 150 từ, bao gồm đầy đủ mở bài, overview, các đoạn thân bài. Phương pháp lựa chọn thông tin mô tả hợp lý. Thực hành ngôn ngữ báo cáo.",
          "Phương pháp viết bài luận IELTS Writing Task 2 tối thiểu 250 từ với cấu trúc đủ mở bài, các đoạn thân bài, kết bài. Thực hành triển khai các luận điểm và phát triển luận điểm đầy đủ, mạch lạc."
        ]
      },
      {
        "skill": "Speaking",
        "badge": "Trôi chảy • Idiomatic • Chuẩn ngữ điệu",
        "color": "teal",
        "points": [
          "Phát triển câu trả lời đủ ý và chính xác. Thực hành triển khai ý, sử dụng từ nối để liên kết các ý trong bài làm. Triển khai bài làm từ tổng quan đến chi tiết. Thực hành làm bài dưới áp lực của thời gian.",
          "Phương pháp kiểm soát tốc độ trả lời vừa phải và hạn chế ngắt quãng trong bài làm.",
          "Thực hành, luyện tập ứng dụng từ vựng theo chủ đề vào trong bài làm. Có thể sử dụng từ vựng để trả lời hoàn chỉnh các câu được hỏi, với sự lựa chọn từ và kết hợp từ phù hợp. Thực hành sử dụng quán ngữ (idiomatic expressions).",
          "Thực hành phối hợp linh hoạt các cấu trúc câu đơn và câu phức, câu ghép trong bài làm.",
          "Thực hành và luyện tập phát âm dễ hiểu, trọng âm chính xác. Có sử dụng các đặc điểm phát âm khác (trọng âm trong câu, nối âm, ngữ điệu…). Luyện tập loại bỏ ảnh hưởng ngữ điệu Tiếng Việt trong khi sử dụng tiếng Anh."
        ]
      }
    ],
    "cardHighlights": [
      "Listening ≥ 27/40 & Reading ≥ 27/40 đề thi chuẩn thật",
      "Writing Task 1 ngôn ngữ báo cáo & Task 2 luận điểm sâu",
      "Speaking tự nhiên, dùng Idioms & xóa ngữ điệu Việt — Cam kết 6.5+"
    ],
    "curriculum": [
      {
        "phase": "Giai đoạn 1: Nâng cấp Tư duy Ngôn ngữ & Từ vựng học thuật Band 6.5+",
        "sessions": "7 buổi",
        "focus": [
          "Phương pháp phối hợp câu đơn, phức, ghép nâng cao giúp tăng điểm Grammatical Range & Accuracy.",
          "Hệ thống cấu tạo từ (Word Formation), Collocations chuẩn và dùng từ đúng văn phong chủ đề.",
          "Listening & Reading chuyên sâu: Xử lý bẫy Paraphrase tinh vi ở Section 3–4 và Passage 2–3."
        ],
        "icpActivity": "Kho từ vựng Collocations theo 10 chủ đề thi thật & bài luyện đọc tốc độ cao trên ICP.",
        "assessment": "Kiểm tra đánh giá Listening & Reading chuẩn mốc 24+/40."
      },
      {
        "phase": "Giai đoạn 2: Chinh phục Writing Task 1 (Ngôn ngữ báo cáo & Map/Process)",
        "sessions": "8 buổi",
        "focus": [
          "Viết bài Task 1 tối thiểu 150 từ đầy đủ Mở bài, Overview sắc bén và Thân bài so sánh hợp lý.",
          "Thực hành ngôn ngữ báo cáo học thuật cho biểu đồ động, biểu đồ tĩnh, Quy trình (Process) và Bản đồ (Map).",
          "Speaking Part 1 & 2: Triển khai ý từ tổng quan đến chi tiết, kiểm soát tốc độ nói và hạn chế ngắt quãng."
        ],
        "icpActivity": "Chấm chữa 1-1 chuyên sâu bài Task 1 + luyện AI Speaking kiểm tra tốc độ nói & ngữ điệu.",
        "assessment": "Mid-term Full Mock Test 4 kỹ năng (Buổi 15) có phân tích Rubric chi tiết."
      },
      {
        "phase": "Giai đoạn 3: Chinh phục Writing Task 2 & Speaking Part 3 Chuyên sâu",
        "sessions": "8 buổi",
        "focus": [
          "Viết bài luận Task 2 tối thiểu 250 từ đầy đủ bố cục, phát triển luận điểm chặt chẽ, không lan man.",
          "Xử lý trọn vẹn 5 dạng bài Task 2 khó: Agree/Disagree, Discuss Both Views, Advantages/Disadvantages, Two-part Question.",
          "Speaking Part 3: Ứng dụng từ vựng chủ đề, quán ngữ (idiomatic expressions), trọng âm câu, nối âm và loại bỏ ngữ điệu Tiếng Việt."
        ],
        "icpActivity": "Luyện phản biện Speaking Part 3 dưới áp lực thời gian & chấm bài luận Song song AI + GV.",
        "assessment": "Đánh giá Speaking 1-1 cùng Giảng viên 8.5 IELTS theo chuẩn phòng thi thật."
      },
      {
        "phase": "Giai đoạn 4: Thực chiến Virtual Test Room & Chốt phong độ Band 6.5+",
        "sessions": "7 buổi",
        "focus": [
          "Giải đề thi thật cập nhật 2026–2027 với áp lực thời gian chuẩn: Listening ≥ 27/40, Reading ≥ 27/40.",
          "Chiến thuật phân bổ 60 phút Writing (20p Task 1 + 40p Task 2) tối đa hóa điểm số.",
          "Phản hồi 1-1 chiến lược đi thi thật và sửa dứt điểm các lỗi cá nhân còn sót lại."
        ],
        "icpActivity": "Thi thử không giới hạn trên IELTS Virtual Test Room giao diện giống 100% thi máy IDP/BC.",
        "assessment": "Final Mock Test 4 kỹ năng (Buổi 30) xác nhận đạt chuẩn đầu ra 6.5+ cam kết."
      }
    ],
    "schedules": [
      {
        "code": "CM-2612A",
        "days": "Thứ 2 – Thứ 4 – Thứ 6",
        "time": "19:30 – 21:00",
        "startDate": "14/12/2026",
        "seats": "Chỉ còn 1 chỗ",
        "status": "hot"
      },
      {
        "code": "CM-2612B",
        "days": "Thứ 3 – Thứ 5 – Thứ 7",
        "time": "20:00 – 21:30",
        "startDate": "22/12/2026",
        "seats": "Còn 3 chỗ",
        "status": "soon"
      },
      {
        "code": "CM-2701A",
        "days": "Thứ 2 – Thứ 4 – Thứ 6",
        "time": "18:00 – 19:30",
        "startDate": "05/01/2027",
        "seats": "Còn 5 chỗ",
        "status": "open"
      },
      {
        "code": "CM-2701B",
        "days": "Thứ 3 – Thứ 5 – Chủ Nhật",
        "time": "19:30 – 21:00",
        "startDate": "14/01/2027",
        "seats": "Mới mở lớp",
        "status": "open"
      }
    ]
  },
  {
    "id": "core-grammar",
    "group": "core",
    "groupLabel": "Tiếng Anh nền tảng",
    "name": "Core Grammar",
    "shortName": "Core Grammar",
    "bandRange": "Ngữ pháp nền tảng",
    "inputBand": "Mất gốc / Hay nhầm lẫn ngữ pháp",
    "outputBand": "Thành thạo ngữ pháp cơ bản",
    "isBestSeller": false,
    "rating": "4.9",
    "reviewCount": 289,
    "duration": "16 buổi (6 tuần)",
    "scheduleDetail": "2–3 buổi/tuần • 90 phút/buổi (Tổng 24 giờ)",
    "classSize": "10–12 học viên",
    "format": "Online trực tiếp qua Zoom + Hệ thống bài tập ICP LMS",
    "originalPrice": "2.400.000đ",
    "promoPrice": "1.990.000đ",
    "shortPromoPrice": "1.99tr",
    "comboSavings": "Giảm ngay 500.000đ khi học ghép cùng khóa Core Pronunciation hoặc IELTS Foundation",
    "nextCourseId": "ielts-foundation",
    "tagline": "Hệ thống hóa toàn bộ ngữ pháp tiếng Anh từ gốc theo tư duy ứng dụng, không học vẹt công thức.",
    "targetAudience": "Xây dựng nền tảng ngữ pháp tiếng Anh từ gốc, dành cho người mất căn bản, hay nhầm lẫn thì và cấu trúc câu khi viết/nói.",
    "signsToJoin": [
      "Bạn thường xuyên chia sai thì động từ, nhầm lẫn giữa các loại từ (danh từ, tính từ, trạng từ).",
      "Bạn học thuộc công thức rời rạc nhưng khi cần viết câu hoặc nói tiếng Anh lại không ghép được thành câu đúng.",
      "Bạn cần củng cố nhanh nền tảng ngữ pháp trong 6 tuần trước khi bước vào luyện thi IELTS."
    ],
    "outcomeType": "list",
    "outcomeIntro": "Mục tiêu đầu ra rõ ràng — chú trọng thực hành áp dụng thực tế thay vì làm bài tập trắc nghiệm khô khan:",
    "outcomes": [
      "Nắm vững các cấu trúc ngữ pháp tiếng Anh cơ bản và thành thạo áp dụng.",
      "Phân biệt và sử dụng chính xác 6 thì cốt lõi xuất hiện hơn 85% trong giao tiếp và bài thi IELTS.",
      "Tự tin xây dựng câu đơn, câu ghép, câu phức đúng cấu trúc ngữ pháp, giảm tối đa lỗi sai khi viết và nói.",
      "Biết cách tự rà soát và sửa lỗi ngữ pháp trong bài viết của chính mình trên hệ thống ICP."
    ],
    "cardHighlights": [
      "Xây nền tảng ngữ pháp tiếng Anh chuẩn từ gốc",
      "Thành thạo từ loại, 6 thì cốt lõi & cấu trúc câu",
      "Áp dụng trực tiếp vào kỹ năng Viết & Nói thực tế"
    ],
    "curriculum": [
      {
        "phase": "Giai đoạn 1: Từ loại & 6 thì cốt lõi",
        "sessions": "6 buổi",
        "focus": [
          "Bản chất và vị trí của 8 từ loại chính (Danh – Động – Tính – Trạng – Giới từ – Mạo từ).",
          "6 thì ứng dụng cao nhất: Hiện tại đơn, Hiện tại tiếp diễn, Hiện tại hoàn thành, Quá khứ đơn, Quá khứ tiếp diễn, Tương lai.",
          "Quy tắc hòa hợp Chủ ngữ – Động từ và cách tránh lỗi chia động từ thường gặp."
        ],
        "icpActivity": "Hệ thống bài tập tương tác theo ngữ cảnh trên ICP LMS chấm điểm tức thì.",
        "assessment": "Bài kiểm tra tổng hợp Từ loại & 6 thì cốt lõi (Buổi 6)."
      },
      {
        "phase": "Giai đoạn 2: Cấu trúc câu đơn, ghép, phức",
        "sessions": "5 buổi",
        "focus": [
          "5 mẫu câu đơn nền tảng trong tiếng Anh và trật tự từ chuẩn.",
          "Cách nối câu bằng liên từ đẳng lập (câu ghép) và mệnh đề phụ thuộc (câu phức: Quan hệ, Thời gian, Nguyên nhân).",
          "Câu bị động (Passive Voice), câu so sánh và câu điều kiện loại 1–2."
        ],
        "icpActivity": "Thực hành viết câu và chuyển đổi cấu trúc câu có phản hồi sửa lỗi chi tiết.",
        "assessment": "Kiểm tra kỹ năng xây dựng câu ghép & câu phức (Buổi 11)."
      },
      {
        "phase": "Giai đoạn 3: Ứng dụng ngữ pháp vào Viết & Nói thực tế",
        "sessions": "5 buổi",
        "focus": [
          "Ứng dụng trực tiếp các cấu trúc đã học để viết đoạn văn ngắn miêu tả bản thân, công việc, thói quen.",
          "Luyện phản xạ nói đúng thì, đúng cấu trúc câu trong các chủ đề hội thoại thường ngày.",
          "Tổng kết checklist tự kiểm tra lỗi ngữ pháp khi làm bài thi."
        ],
        "icpActivity": "Nộp bài viết đoạn văn & thu âm câu trả lời ngắn trên ICP để giáo viên đánh giá.",
        "assessment": "Bài đánh giá đầu ra Core Grammar (Buổi 16) xác nhận làm chủ ngữ pháp cơ bản."
      }
    ],
    "schedules": [
      {
        "code": "CG-2612A",
        "days": "Thứ 3 – Thứ 5 – Thứ 7",
        "time": "19:30 – 21:00",
        "startDate": "17/12/2026",
        "seats": "Còn 4 chỗ",
        "status": "soon"
      },
      {
        "code": "CG-2701A",
        "days": "Thứ 2 – Thứ 4",
        "time": "20:00 – 21:30",
        "startDate": "04/01/2027",
        "seats": "Còn 7 chỗ",
        "status": "open"
      },
      {
        "code": "CG-2701B",
        "days": "Thứ 7 – Chủ Nhật",
        "time": "15:00 – 16:30",
        "startDate": "16/01/2027",
        "seats": "Mới mở lớp",
        "status": "open"
      }
    ]
  },
  {
    "id": "core-pronunciation",
    "group": "core",
    "groupLabel": "Tiếng Anh nền tảng",
    "name": "Core Pronunciation",
    "shortName": "Core Pronunciation",
    "bandRange": "Phát âm nền tảng (IPA + AI)",
    "inputBand": "Phát âm chưa chuẩn / Ngữ điệu Việt",
    "outputBand": "Phát âm chuẩn quốc tế IPA",
    "isBestSeller": false,
    "rating": "5.0",
    "reviewCount": 312,
    "duration": "16 buổi (6 tuần)",
    "scheduleDetail": "2–3 buổi/tuần • 90 phút/buổi (Tổng 24 giờ)",
    "classSize": "8–10 học viên",
    "format": "Online Zoom + AI Speaking chấm từng âm vị trên ICP",
    "originalPrice": "2.400.000đ",
    "promoPrice": "1.990.000đ",
    "shortPromoPrice": "1.99tr",
    "comboSavings": "Giảm ngay 500.000đ khi đăng ký kèm Core Grammar hoặc bất kỳ khóa IELTS nào",
    "nextCourseId": "ielts-sprint",
    "tagline": "Chuẩn hóa 44 âm IPA, trọng âm, nối âm và ngữ điệu tự nhiên với công nghệ AI Speaking chấm từng âm vị.",
    "targetAudience": "Xây dựng nền tảng phát âm tiếng Anh chuẩn quốc tế IPA, dành cho người phát âm chưa chuẩn, bị ảnh hưởng ngữ điệu tiếng Việt hoặc nghe khó bắt âm.",
    "signsToJoin": [
      "Bạn hay đọc tiếng Anh theo kiểu \"Việt hóa\", thiếu âm cuối (ending sounds) nên người nghe khó hiểu.",
      "Bạn biết từ vựng khi đọc mặt chữ nhưng khi nghe người bản xứ nói lại không nhận ra từ đó.",
      "Bạn muốn luyện nói hàng ngày và được AI chỉ ra chính xác âm nào sai khẩu hình để sửa ngay lập tức."
    ],
    "outcomeType": "list",
    "outcomeIntro": "Tích hợp luyện tập & chấm điểm từng âm vị bằng công nghệ AI Speaking trên nền tảng ICP giúp tối đa thời gian thực hành:",
    "outcomes": [
      "Nắm vững việc phát âm chuẩn tiếng Anh cơ bản và thành thạo áp dụng.",
      "Đọc chính xác 44 âm quốc tế IPA, tự tra từ điển và phát âm đúng bất kỳ từ mới nào mà không cần đoán.",
      "Làm chủ trọng âm từ, âm cuối (/s/, /z/, /ed/), nối âm và ngữ điệu câu tự nhiên, xóa bỏ ảnh hưởng ngữ điệu tiếng Việt.",
      "Cải thiện rõ rệt khả năng nghe hiểu (Listening) nhờ nhận diện đúng âm thanh chuẩn bản xứ."
    ],
    "cardHighlights": [
      "Chuẩn hóa toàn bộ 44 âm IPA & khẩu hình chuẩn",
      "Chấm điểm chi tiết từng âm vị bằng AI Speaking ICP",
      "Luyện trọng âm, nối âm & Shadowing nói tự nhiên"
    ],
    "curriculum": [
      {
        "phase": "Giai đoạn 1: 44 âm IPA chuẩn (Nguyên âm & Phụ âm)",
        "sessions": "6 buổi",
        "focus": [
          "Hướng dẫn vị trí môi – răng – lưỡi chi tiết cho 20 nguyên âm (đơn, đôi) và 24 phụ âm chuẩn IPA.",
          "Xử lý triệt để các cặp âm người Việt dễ sai: /i:/ - /ɪ/, /θ/ - /ð/, /ʃ/ - /s/, /tʃ/ - /dʒ/.",
          "Thực hành đọc phiên âm từ điển chính xác ngay từ buổi thứ 3."
        ],
        "icpActivity": "AI Speaking trên ICP chấm điểm từng âm vị (Phoneme-level scoring) sau mỗi buổi học.",
        "assessment": "Kiểm tra độ chuẩn 44 âm IPA trên hệ thống AI Speaking (Buổi 6)."
      },
      {
        "phase": "Giai đoạn 2: Trọng âm từ, âm cuối & nối âm",
        "sessions": "5 buổi",
        "focus": [
          "Quy tắc đánh trọng âm từ 2–4 âm tiết và cách giảm âm (Schwa /ə/) giúp nói nhẹ, tự nhiên.",
          "Chuẩn hóa âm cuối (Ending Sounds), cách đọc đuôi -s/-es và -ed chính xác 100%.",
          "Kỹ thuật nối âm (Linking), đồng hóa âm và nuốt âm trong câu nói thực tế."
        ],
        "icpActivity": "Luyện đọc cụm từ & câu dài trên ICP với biểu đồ so sánh sóng âm chuẩn.",
        "assessment": "Đánh giá giữa khóa về trọng âm & âm cuối cùng Giảng viên (Buổi 11)."
      },
      {
        "phase": "Giai đoạn 3: Ngữ điệu tự nhiên & Shadowing thực chiến",
        "sessions": "5 buổi",
        "focus": [
          "Trọng âm trong câu (Sentence Stress), ngắt nghỉ nhịp điệu (Chunking) và ngữ điệu lên xuống tự nhiên.",
          "Thực hành kỹ thuật Shadowing (nói nhại chuẩn tốc độ) qua các đoạn hội thoại và bài mẫu Speaking.",
          "Loại bỏ thói quen nói đều đều, thiếu cảm xúc do ảnh hưởng ngữ điệu tiếng Việt."
        ],
        "icpActivity": "Thử thách 7 ngày Shadowing trên AI Speaking ICP đạt ngưỡng chuẩn ≥ 85%.",
        "assessment": "Final Speaking Assessment (Buổi 16) so sánh bản ghi âm Ngày 1 và Ngày 16."
      }
    ],
    "schedules": [
      {
        "code": "CP-2612A",
        "days": "Thứ 2 – Thứ 4 – Thứ 6",
        "time": "18:00 – 19:30",
        "startDate": "16/12/2026",
        "seats": "Còn 3 chỗ",
        "status": "soon"
      },
      {
        "code": "CP-2701A",
        "days": "Thứ 3 – Thứ 5",
        "time": "20:00 – 21:30",
        "startDate": "05/01/2027",
        "seats": "Còn 6 chỗ",
        "status": "open"
      },
      {
        "code": "CP-2701B",
        "days": "Thứ 7 – Chủ Nhật",
        "time": "10:00 – 11:30",
        "startDate": "16/01/2027",
        "seats": "Mới mở lớp",
        "status": "open"
      }
    ]
  }
] as Course[]

export function getCourseById(id: string) {
  return COURSES.find((course) => course.id === id)
}

export function getRelatedCourses(course: Course, limit = 3) {
  const next = COURSES.find((item) => item.id === course.nextCourseId)
  const rest = COURSES.filter((item) => item.id !== course.id && item.id !== next?.id)
  return [next, ...rest].filter(Boolean).slice(0, limit) as Course[]
}
