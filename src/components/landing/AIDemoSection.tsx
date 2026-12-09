"use client"

import { motion, useInView } from "framer-motion"
import { useRef, useState } from "react"
import CheckmateButton from "./CheckmateButton"
import SectionContainer from "./SectionContainer"
import SectionHead from "./SectionHead"
import { FadeUp, usePrefersReducedMotion } from "./motion"

type SkillKey = "writing" | "speaking" | "listening" | "reading"

type SkillInfo = {
  label: string
  score: string
  tone: "up" | "flat" | "down"
  week: string
  focus: string
  target: string
  progress: number
  bottlenecks: string[]
  actions: string[]
  task: string
}

const SKILLS: Record<SkillKey, SkillInfo> = {
  writing: {
    label: "Writing",
    score: "5.0 ↓",
    tone: "down",
    week: "Dữ liệu tuần 5",
    focus: "Writing · Task Response",
    target: "5.0 → 6.0",
    progress: 62,
    bottlenecks: [
      "Task Response: Ý tưởng chưa phát triển đủ sâu",
      "Lỗi lặp lại trong cấu trúc câu đơn & liên từ",
      "Thiếu ví dụ cụ thể cho luận điểm đoạn thân bài 2",
    ],
    actions: [
      "Tăng cường 2 bài Writing Task 2 trọng tâm theo dạng Opinion",
      "Chữa trực tiếp khung lập luận (outline) ngay trong buổi Live",
      "Bổ sung feedback chi tiết theo từng lỗi ngữ pháp lặp lại",
      "Kiểm tra lại tiến độ viết sau 7 ngày trên hệ thống",
    ],
    task: "AI Writing Feedback · 2 bài Task 2",
  },
  speaking: {
    label: "Speaking",
    score: "5.5 →",
    tone: "flat",
    week: "Dữ liệu tuần 5",
    focus: "Speaking · Fluency & Coherence",
    target: "5.5 → 6.5",
    progress: 70,
    bottlenecks: [
      "Ngập ngừng (hesitation) nhiều ở Part 2 sau giây thứ 45",
      "Phát âm thiếu âm cuối (ending sounds) ở các từ học thuật",
      "Từ nối câu còn đơn giản, chưa mở rộng được câu trả lời Part 3",
    ],
    actions: [
      "Luyện cấu trúc mở rộng ý 3 bước cho Speaking Part 2 & 3",
      "Giảng viên sửa trực tiếp ngữ điệu & nhấn âm trong lớp Live",
      "Giao luyện nói mỗi ngày 10 phút theo chủ đề sát đề thi thật",
      "Chấm lại điểm trôi chảy & phát âm vào cuối tuần",
    ],
    task: "Topic Talk AI · 3 chủ đề Part 2",
  },
  listening: {
    label: "Listening",
    score: "6.0 ↗",
    tone: "up",
    week: "Dữ liệu tuần 5",
    focus: "Listening · Section 3 & 4",
    target: "6.0 → 7.0",
    progress: 78,
    bottlenecks: [
      "Dễ mất tập trung khi gặp thông tin gây nhiễu (distractors)",
      "Tốc độ nhận diện paraphrase ở dạng Multiple Choice còn chậm",
      "Sai chính tả số ít/số nhiều ở câu điền từ Section 4",
    ],
    actions: [
      "Rèn kỹ thuật gạch từ khóa & dự đoán loại từ trước khi nghe",
      "Phân tích bẫy distractors điển hình trong buổi Live",
      "Luyện nghe chép chính tả đoạn ngắn cho các từ học thuật",
      "Làm 1 bài Mini Mock Test Section 3–4 có tính giờ",
    ],
    task: "Virtual Test Room · Listening Drill",
  },
  reading: {
    label: "Reading",
    score: "6.5 ↗",
    tone: "up",
    week: "Dữ liệu tuần 5",
    focus: "Reading · True / False / Not Given",
    target: "6.5 → 7.5",
    progress: 84,
    bottlenecks: [
      "Phân vân giữa False và Not Given do suy diễn ngoài bài đọc",
      "Tốn quá 22 phút cho Passage 3 khiến thiếu giờ soát bài",
      "Chưa nhận diện nhanh từ đồng nghĩa học thuật",
    ],
    actions: [
      "Áp dụng quy trình đối chiếu mệnh đề chính xác 3 bước",
      "Luyện chiến thuật phân bổ thời gian 15–20–25 phút",
      "Tổng hợp bộ từ đồng nghĩa (synonym bank) theo chủ đề yếu",
      "Thi thử full Reading 60 phút trên phòng thi ảo",
    ],
    task: "Virtual Test Room · Full Reading",
  },
}

const SKILL_ORDER: SkillKey[] = ["writing", "speaking", "listening", "reading"]

export default function AIDemoSection() {
  const reduced = usePrefersReducedMotion()
  const ref = useRef<HTMLDivElement | null>(null)
  const inView = useInView(ref, { once: true, amount: 0.25 })
  const [activeSkill, setActiveSkill] = useState<SkillKey>("writing")
  const active = SKILLS[activeSkill]

  return (
    <SectionContainer mint id="ai-demo">
      <FadeUp>
        <SectionHead
          kicker="IELTS Checkmate in action"
          title={
            <>
              AI nhìn thấy gì.
              <br />
              <span className="mark-coral">Giảng viên làm gì.</span>
            </>
          }
          description={
            <>
              AI cung cấp dữ liệu và phản hồi tức thì. Giảng viên vẫn là người quyết định cách dạy.{" "}
              <strong>Bấm chọn từng kỹ năng bên dưới để xem cách hệ thống phối hợp:</strong>
            </>
          }
        />
      </FadeUp>

      <div className="demo-grid" ref={ref}>
        <motion.div
          className="demo-panel demo-panel-skills"
          initial={reduced ? false : { opacity: 0, x: -28 }}
          animate={inView ? { opacity: 1, x: 0 } : undefined}
          transition={{ duration: 0.5, ease: [0.22, 1, 0.36, 1] }}
        >
          <div className="demo-panel-head">
            <h3>Xu hướng kỹ năng</h3>
            <span className="demo-hint">Chọn kỹ năng</span>
          </div>

          <div className="skill-selector" role="tablist" aria-label="Chọn kỹ năng">
            {SKILL_ORDER.map((key) => {
              const skill = SKILLS[key]
              const isActive = activeSkill === key
              return (
                <button
                  key={key}
                  type="button"
                  role="tab"
                  aria-selected={isActive}
                  className={`skill-btn${isActive ? " is-active" : ""}`}
                  onClick={() => setActiveSkill(key)}
                >
                  <span>{skill.label}</span>
                  <b className={skill.tone}>{skill.score}</b>
                </button>
              )
            })}
          </div>

          <div className="adjust" key={`bottleneck-${activeSkill}`}>
            <b>Điểm nghẽn được phát hiện</b>
            <ul>
              {active.bottlenecks.map((item) => (
                <li key={item}>{item}</li>
              ))}
            </ul>
          </div>
        </motion.div>

        <motion.div
          className="demo-panel demo-panel-teacher"
          initial={reduced ? false : { opacity: 0, x: 28 }}
          animate={inView ? { opacity: 1, x: 0 } : undefined}
          transition={{ duration: 0.5, delay: reduced ? 0 : 0.1, ease: [0.22, 1, 0.36, 1] }}
        >
          <div className="demo-teacher-top">
            <div>
              <h3>Giảng viên điều chỉnh</h3>
              <p>Kế hoạch can thiệp cá nhân hóa dựa trên dữ liệu luyện tập</p>
            </div>
            <span className="badge live">{active.week}</span>
          </div>

          <div className="teach-box" key={`focus-${activeSkill}`}>
            <div className="row">
              <span>{active.focus}</span>
              <b>{active.target}</b>
            </div>
            <div className="progress-bar">
              <motion.i
                key={activeSkill}
                initial={reduced ? false : { width: 0 }}
                animate={{ width: `${active.progress}%` }}
                transition={{ duration: 0.55, ease: [0.22, 1, 0.36, 1] }}
              />
            </div>
          </div>

          <p className="demo-actions-label">Hành động của giảng viên trong tuần</p>
          <ul className="demo-actions" key={`actions-${activeSkill}`}>
            {active.actions.map((item) => (
              <li key={item}>
                <span>✓</span>
                {item}
              </li>
            ))}
          </ul>

          <div className="demo-task">
            <span>Nhiệm vụ giao trên nền tảng ICP:</span>
            <b key={`task-${activeSkill}`}>{active.task}</b>
          </div>

          <div className="demo-footer">
            <span>Toàn bộ tiến độ được lưu tự động và theo dõi sát sao.</span>
            <CheckmateButton variant="primary" href="#tu-van" className="demo-cta-btn">
              Trải nghiệm nền tảng học tập →
            </CheckmateButton>
          </div>
        </motion.div>
      </div>
    </SectionContainer>
  )
}
