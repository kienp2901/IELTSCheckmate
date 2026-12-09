"use client"

import { motion, useInView } from "framer-motion"
import { useEffect, useRef, useState } from "react"
import CheckmateButton from "./CheckmateButton"
import { FadeUp, TypeWriter, usePrefersReducedMotion } from "./motion"

const SKILLS = [
  { label: "Listening", value: "6.5 ↗", tone: "up", width: "78%" },
  { label: "Reading", value: "6.5 ↗", tone: "up", width: "80%" },
  { label: "Speaking", value: "5.5 →", tone: "flat", width: "62%" },
  { label: "Writing", value: "5.0 ↓", tone: "down", width: "52%" },
] as const

export default function HeroBanner() {
  const reduced = usePrefersReducedMotion()
  const [prefixDone, setPrefixDone] = useState(reduced)
  const [markDone, setMarkDone] = useState(reduced)
  const [boardReady, setBoardReady] = useState(reduced)
  const boardRef = useRef<HTMLDivElement | null>(null)
  const boardInView = useInView(boardRef, { once: true, amount: 0.35 })

  useEffect(() => {
    if (reduced) {
      setPrefixDone(true)
      setMarkDone(true)
      setBoardReady(true)
    }
  }, [reduced])

  useEffect(() => {
    if (boardInView) setBoardReady(true)
  }, [boardInView])

  return (
    <section className="hero" id="top">
      <div className="hero-bg">
        <div className="blob blob1" />
        <div className="blob blob2" />
        <div className="checkzone checker" />
      </div>
      <div className="container hero-inner">
        <div>
          <FadeUp>
            <span className="eyebrow">
              <i /> Học có người dẫn · Luyện cùng AI
            </span>
          </FadeUp>

          <h1 className={reduced ? undefined : "hero-title"}>
            {reduced ? (
              <HeroTitleFull />
            ) : (
              <>
                <span className="hero-title-sizer" aria-hidden>
                  <HeroTitleFull />
                </span>
                <span className="hero-title-typed">
                  <TypeWriter
                    as="span"
                    text="Tăng band IELTS bằng "
                    delay={280}
                    speed={36}
                    showCursor
                    onDone={() => setPrefixDone(true)}
                  />
                  {prefixDone ? (
                    <span className="mark-jade">
                      {markDone ? (
                        "dữ liệu thật"
                      ) : (
                        <TypeWriter
                          as="span"
                          text="dữ liệu thật"
                          speed={36}
                          showCursor
                          onDone={() => setMarkDone(true)}
                        />
                      )}
                    </span>
                  ) : null}
                  {markDone ? (
                    <TypeWriter as="span" text=", không học mò." speed={36} showCursor />
                  ) : null}
                </span>
              </>
            )}
          </h1>

          <FadeUp delay={0.12}>
            <p>
              IELTS Checkmate kết hợp lớp học Live tương tác (tối đa 10 học viên) cùng nền tảng ICP & AI theo dõi sát
              điểm nghẽn từng kỹ năng—để giảng viên điều chỉnh đúng thứ bạn cần cải thiện mỗi tuần.
            </p>
          </FadeUp>

          <FadeUp delay={0.18}>
            <div className="hero-actions">
              <CheckmateButton variant="primary" href="#test">
                Test đầu vào miễn phí →
              </CheckmateButton>
              <CheckmateButton variant="ghost" href="#courses">
                Khám phá lộ trình
              </CheckmateButton>
            </div>
          </FadeUp>

          <FadeUp delay={0.26}>
            <div className="hero-strip">
              <span>
                <i>✓</i> Tối đa 10 học viên / lớp
              </span>
              <span>
                <i>✓</i> Giảng viên 8.0 – 8.5 IELTS
              </span>
              <span>
                <i>✓</i> Cam kết đầu ra minh bạch
              </span>
            </div>
          </FadeUp>
        </div>

        <div className="hero-visual" aria-label="Minh họa hồ sơ tiến độ học viên" ref={boardRef}>
          <motion.div
            className="moveboard"
            initial={reduced ? false : { opacity: 0, y: 28, rotate: -4 }}
            animate={
              boardReady
                ? { opacity: 1, y: 0, rotate: -1 }
                : { opacity: 0, y: 28, rotate: -4 }
            }
            transition={{ duration: 0.55, ease: [0.22, 1, 0.36, 1] }}
          >
            <div className="mb-top">
              <div className="mb-profile">
                <div className="mb-avatar">ICP</div>
                <div>
                  <small>Hồ sơ tiến độ học viên · Tuần 6/10</small>
                  <b>Lộ trình IELTS Level 6.5+</b>
                </div>
              </div>
              <div className="mb-goal">
                <span>Mục tiêu</span>
                <strong>5.0 → 6.5</strong>
              </div>
            </div>

            <div className="mb-body">
              <div className="mb-skills">
                {SKILLS.map((skill, index) => (
                  <motion.div
                    key={skill.label}
                    className={`sq tone-${skill.tone}`}
                    initial={reduced ? false : { opacity: 0, y: 12 }}
                    animate={boardReady ? { opacity: 1, y: 0 } : { opacity: 0, y: 12 }}
                    transition={{ delay: reduced ? 0 : 0.2 + index * 0.08, duration: 0.35 }}
                  >
                    <div className="sq-head">
                      <b>{skill.label}</b>
                      <span className={skill.tone}>{skill.value}</span>
                    </div>
                    <div className="sq-bar">
                      <motion.i
                        initial={reduced ? false : { width: 0 }}
                        animate={boardReady ? { width: skill.width } : { width: 0 }}
                        transition={{
                          duration: 0.55,
                          delay: reduced ? 0 : 0.28 + index * 0.08,
                          ease: [0.22, 1, 0.36, 1],
                        }}
                      />
                    </div>
                  </motion.div>
                ))}
              </div>

              <div className="mb-panels">
                <motion.div
                  className="mb-insight"
                  initial={reduced ? false : { opacity: 0, y: 16 }}
                  animate={boardReady ? { opacity: 1, y: 0 } : { opacity: 0, y: 16 }}
                  transition={{ delay: reduced ? 0 : 0.7, duration: 0.4 }}
                >
                  <div className="mb-panel-label">
                    <i /> AI phát hiện điểm nghẽn
                  </div>
                  <b>Writing · Task Response</b>
                  <p>Lập luận đoạn thân bài 2 còn thiếu ví dụ cụ thể, lặp cấu trúc câu đơn.</p>
                </motion.div>

                <motion.div
                  className="mb-action"
                  initial={reduced ? false : { opacity: 0, y: 16 }}
                  animate={boardReady ? { opacity: 1, y: 0 } : { opacity: 0, y: 16 }}
                  transition={{ delay: reduced ? 0 : 0.82, duration: 0.4 }}
                >
                  <div className="mb-panel-label">
                    <i /> Giảng viên điều chỉnh
                  </div>
                  <b>Giao 2 bài Task 2 trọng tâm</b>
                  <p>Chữa trực tiếp dàn ý trong buổi Live thứ 5 & kiểm tra lại sau 7 ngày.</p>
                </motion.div>
              </div>
            </div>
          </motion.div>
        </div>
      </div>
    </section>
  )
}

function HeroTitleFull() {
  return (
    <>
      Tăng band IELTS bằng <span className="mark-jade">dữ liệu thật</span>, không học mò.
    </>
  )
}
