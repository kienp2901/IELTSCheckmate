"use client"

import { motion, useInView } from "framer-motion"
import type { ReactNode } from "react"
import { useRef } from "react"
import { FadeUp, RevealItem, StaggerChildren, usePrefersReducedMotion } from "./motion"

const FEATURES: {
  title: string
  description: string
  tone: "teal" | "orange" | "sun"
  icon: ReactNode
}[] = [
  {
    title: "Live Class",
    description:
      "Học trực tiếp cùng giảng viên IELTS 8.0–8.5, sĩ số tối đa 10 học viên, tương tác và nhận phản hồi ngay trong buổi học.",
    tone: "teal",
    icon: (
      <svg fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24" aria-hidden>
        <path
          strokeLinecap="round"
          strokeLinejoin="round"
          d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"
        />
      </svg>
    ),
  },
  {
    title: "AI Practice",
    description:
      "Luyện Speaking qua Topic Talk và chấm chữa Writing chi tiết 24/7, ghi nhận lỗi lặp lại theo đúng tiêu chí IELTS.",
    tone: "orange",
    icon: (
      <svg fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24" aria-hidden>
        <path
          strokeLinecap="round"
          strokeLinejoin="round"
          d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"
        />
      </svg>
    ),
  },
  {
    title: "Skill Tracking",
    description:
      "Theo dõi xu hướng 4 kỹ năng và mức độ hoàn thành bài tập theo từng tuần để không bỏ sót điểm yếu nào.",
    tone: "teal",
    icon: (
      <svg fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24" aria-hidden>
        <path
          strokeLinecap="round"
          strokeLinejoin="round"
          d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
        />
      </svg>
    ),
  },
  {
    title: "Progress Evaluation",
    description:
      "Kiểm tra định kỳ trong phòng thi ảo Virtual Test Room và cập nhật lộ trình sát với ngày thi thực tế.",
    tone: "sun",
    icon: (
      <svg fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24" aria-hidden>
        <path
          strokeLinecap="round"
          strokeLinejoin="round"
          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
        />
      </svg>
    ),
  },
]

export default function PlatformSection() {
  const reduced = usePrefersReducedMotion()
  const blockRef = useRef<HTMLDivElement | null>(null)
  const inView = useInView(blockRef, { once: true, amount: 0.35 })

  return (
    <section className="section" id="platform">
      <div className="container">
        <FadeUp>
          <div className="section-head">
            <div className="kicker">Learning experience</div>
            <h2>Trải nghiệm học tập toàn diện</h2>
            <p>Live class là nơi giảng viên dẫn đường. Nền tảng là nơi toàn bộ quá trình luyện tập được ghi nhận.</p>
          </div>
        </FadeUp>

        <StaggerChildren className="experience" stagger={0.09}>
          {FEATURES.map((feature) => (
            <RevealItem key={feature.title} className="exp-card">
              <div className={`icon ${feature.tone}`}>{feature.icon}</div>
              <h3>{feature.title}</h3>
              <p>{feature.description}</p>
            </RevealItem>
          ))}
        </StaggerChildren>

        <FadeUp delay={0.1}>
          <div className="same-class" ref={blockRef}>
            <div className="same-class-intro">
              <div className="kicker">Personalized by data</div>
              <h3>
                Cùng một lớp.
                <br />
                Không nhất thiết cùng một ưu tiên.
              </h3>
              <p>Dữ liệu luyện tập ngoài giờ học giúp giảng viên biết chính xác mỗi học viên đang cần gì tiếp theo.</p>
            </div>

            <div className="same-class-students">
              <div className="student">
                <div className="student-head">
                  <strong>Học viên A</strong>
                  <span className="student-tag student-tag-sun">Ưu tiên Writing</span>
                </div>
                <div className="student-metric">
                  <span>Task Response</span>
                  <b>55% mục tiêu</b>
                </div>
                <div className="mini-progress">
                  <motion.i
                    initial={reduced ? false : { width: 0 }}
                    animate={inView ? { width: "55%" } : { width: 0 }}
                    transition={{ duration: 0.8, delay: 0.15, ease: [0.22, 1, 0.36, 1] }}
                  />
                </div>
                <ul>
                  <li>Hoàn thành 2 dàn ý Task 2 dạng Opinion</li>
                  <li>Sửa lỗi lặp cấu trúc câu với AI Writing</li>
                </ul>
              </div>

              <div className="student student-jade">
                <div className="student-head">
                  <strong>Học viên B</strong>
                  <span className="student-tag student-tag-jade">Ưu tiên Speaking</span>
                </div>
                <div className="student-metric">
                  <span>Fluency & Coherence</span>
                  <b>72% mục tiêu</b>
                </div>
                <div className="mini-progress">
                  <motion.i
                    initial={reduced ? false : { width: 0 }}
                    animate={inView ? { width: "72%" } : { width: 0 }}
                    transition={{ duration: 0.8, delay: 0.28, ease: [0.22, 1, 0.36, 1] }}
                  />
                </div>
                <ul>
                  <li>Luyện 3 chủ đề Topic Talk Part 2 (2 phút)</li>
                  <li>Giảm ngập ngừng (hesitation) & nối ý tự nhiên</li>
                </ul>
              </div>
            </div>
          </div>
        </FadeUp>
      </div>
    </section>
  )
}
