"use client"

import React, { FormEvent, useCallback, useEffect, useMemo, useRef, useState } from "react"
import { AnimatePresence, motion } from "framer-motion"
import { useContentSection, useCourseById, useCourses } from "@/content"
import { api } from "@/api/api"
import { useDialog } from "@/contexts/DialogContext"
import { normalizeCurriculumModule } from "@/data/courses"
import { usePrefersReducedMotion } from "./motion"

const accordionTransition = {
  height: { duration: 0.34, ease: [0.22, 1, 0.36, 1] as const },
  opacity: { duration: 0.22 },
}

type CourseDetailViewProps = {
  courseId: string
  onBack: () => void
  onOpenCourse: (courseId: string) => void
}

type ToastItem = {
  id: number
  message: string
  type: "success" | "error"
}

const SKILL_STYLES: Record<string, string> = {
  emerald: "tone-emerald",
  forest: "tone-forest",
  coral: "tone-coral",
  teal: "tone-teal",
}

const SKILL_ICONS: Record<string, React.ReactNode> = {
  Listening: (
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15.536 8.464a5 5 0 010 7.072M18.364 5.636a9 9 0 010 12.728M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z" />
    </svg>
  ),
  Reading: (
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
    </svg>
  ),
  Writing: (
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
    </svg>
  ),
  Speaking: (
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
    </svg>
  ),
}

function SectionIcon({ d }: { d: string }) {
  return (
    <div className="cd-section-icon">
      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d={d} />
      </svg>
    </div>
  )
}

export default function CourseDetailView({ courseId, onBack, onOpenCourse }: CourseDetailViewProps) {
  const courses = useCourses()
  const course = useCourseById(courseId)
  const detailContent = useContentSection("course_detail")
  const { openDialog, openPlacementTest } = useDialog()
  const reducedMotion = usePrefersReducedMotion()
  const [openModule, setOpenModule] = useState(0)
  const [openSection, setOpenSection] = useState(0)
  const [activeAnchor, setActiveAnchor] = useState(detailContent.anchors[0]?.id || "")
  const [openFaq, setOpenFaq] = useState(0)
  const [isSubmitting, setIsSubmitting] = useState(false)
  const [sidebarSubmitting, setSidebarSubmitting] = useState(false)
  const [submitted, setSubmitted] = useState(false)
  const [sidebarSubmitted, setSidebarSubmitted] = useState(false)
  const [form, setForm] = useState({ name: "", phone: "", classCode: "", note: "" })
  const [sidebarForm, setSidebarForm] = useState({ name: "", phone: "", note: "" })
  const [toasts, setToasts] = useState<ToastItem[]>([])
  const toastIdRef = useRef(0)

  const related = useMemo(() => {
    if (!course) return []
    const next = courses.find((item) => item.id === course.nextCourseId)
    const rest = courses.filter((item) => item.id !== course.id && item.id !== next?.id)
    return [next, ...rest].filter((item) => item != null).slice(0, 3)
  }, [course, courses])
  const nextCourse = useMemo(() => {
    if (!course) return undefined
    return courses.find((item) => item.id === course.nextCourseId) || related[0]
  }, [course, courses, related])

  const dismissToast = useCallback((id: number) => {
    setToasts((prev) => prev.filter((toast) => toast.id !== id))
  }, [])

  const showToast = useCallback(
    (message: string, type: "success" | "error" = "success") => {
      const id = ++toastIdRef.current
      setToasts((prev) => [...prev, { id, message, type }])
      window.setTimeout(() => dismissToast(id), 5500)
    },
    [dismissToast]
  )

  useEffect(() => {
    setOpenModule(0)
    setOpenSection(0)
    setActiveAnchor(detailContent.anchors[0]?.id || "")
    setOpenFaq(0)
    setSubmitted(false)
    setSidebarSubmitted(false)
    setToasts([])
    setForm({
      name: "",
      phone: "",
      classCode: course?.schedules?.[0]?.code || "",
      note: "",
    })
    setSidebarForm({ name: "", phone: "", note: "" })
    window.scrollTo({ top: 0, behavior: "smooth" })
  }, [courseId, course, detailContent.anchors])

  if (!course) {
    return (
      <div className="course-detail-view">
        <div className="cd-shell cd-missing">
          <p>Không tìm thấy khóa học.</p>
          <button type="button" className="cd-btn cd-btn-emerald" onClick={onBack}>
            ← Quay lại danh sách khóa học
          </button>
        </div>
      </div>
    )
  }

  const scrollToSection = (id: string) => {
    if (detailContent.anchors.some((anchor) => anchor.id === id)) {
      setActiveAnchor(id)
    }
    document.getElementById(id)?.scrollIntoView({ behavior: "smooth", block: "start" })
  }

  const handleMainSubmit = async (event: FormEvent) => {
    event.preventDefault()
    if (!form.name.trim() || !form.phone.trim()) {
      showToast("Vui lòng nhập đầy đủ Họ tên và Số điện thoại liên hệ.", "error")
      return
    }
    setIsSubmitting(true)
    try {
      await api.contact.create({
        name: form.name,
        phone: form.phone,
        message: [
          `Khóa học: ${course.name} (${course.bandRange})`,
          form.classCode ? `Mã lớp / Gói: ${form.classCode}` : "",
          form.note ? `Ghi chú: ${form.note}` : "",
        ]
          .filter(Boolean)
          .join("\n"),
      })
      setSubmitted(true)
      showToast(
        `Cảm ơn ${form.name.trim()}! Chuyên viên IELTS Checkmate đã nhận yêu cầu tư vấn khóa ${course.name} và sẽ gọi lại số ${form.phone.trim()} trong 15 phút.`,
        "success"
      )
    } catch (error: any) {
      showToast(error?.message || "Không gửi được yêu cầu. Vui lòng thử lại!", "error")
    } finally {
      setIsSubmitting(false)
    }
  }

  const handleSidebarSubmit = async (event: FormEvent) => {
    event.preventDefault()
    if (!sidebarForm.name.trim() || !sidebarForm.phone.trim()) {
      showToast("Vui lòng nhập đầy đủ Họ tên và Số điện thoại liên hệ.", "error")
      return
    }
    setSidebarSubmitting(true)
    try {
      await api.contact.create({
        name: sidebarForm.name,
        phone: sidebarForm.phone,
        message: [
          `Đăng ký học thử: ${course.name} (${course.bandRange})`,
          sidebarForm.note ? `Ghi chú: ${sidebarForm.note}` : "",
        ]
          .filter(Boolean)
          .join("\n"),
      })
      setSidebarSubmitted(true)
      showToast(
        `Cảm ơn ${sidebarForm.name.trim()}! Chuyên viên IELTS Checkmate đã nhận yêu cầu tư vấn khóa ${course.name} và sẽ gọi lại số ${sidebarForm.phone.trim()} trong 15 phút.`,
        "success"
      )
    } catch (error: any) {
      showToast(error?.message || "Không gửi được yêu cầu. Vui lòng thử lại!", "error")
    } finally {
      setSidebarSubmitting(false)
    }
  }

  const selectClass = (code: string, label: string) => {
    setForm((prev) => ({
      ...prev,
      classCode: `Lớp ${code} — ${label}`,
      note: prev.note || `Quan tâm lớp ${label}`,
    }))
    scrollToSection("detail-register-form")
    showToast(`Đã chọn sẵn mã lớp ${code} trong form đăng ký!`, "success")
  }

  const selectPackage = (label: string) => {
    setForm((prev) => ({ ...prev, classCode: label }))
    scrollToSection("detail-register-form")
    showToast(`Đã chọn ${label}. Vui lòng điền SĐT để nhận báo giá!`, "success")
  }

  return (
    <div className="course-detail-view view-transition">
      <div className="cd-breadcrumb">
        <div className="cd-shell">
          <nav>
            <button type="button" onClick={onBack}>
              Trang chủ
            </button>
            <span>›</span>
            <button type="button" onClick={onBack}>
              Khóa học
            </button>
            <span>›</span>
            <span className="cd-crumb-mid">{course.groupLabel}</span>
            <span>›</span>
            <strong>{course.name}</strong>
          </nav>
          <button type="button" className="cd-back" onClick={onBack}>
            ← Quay lại trang chủ
          </button>
        </div>
      </div>

      <section className="cd-hero">
        <div className="cd-shell">
          <div className="cd-hero-grid">
            <div className="cd-hero-main">
              <div className="cd-badges">
                <span className="cd-badge forest">{course.groupLabel}</span>
                <span className="cd-badge jade">{course.bandRange}</span>
                {course.isBestSeller ? <span className="cd-badge coral">★ Khóa Best Seller</span> : null}
              </div>

              <h1>
                Khóa học {course.name} <span>({course.bandRange})</span>
              </h1>
              <p className="cd-tagline">{course.tagline}</p>

              <div className="cd-rating">
                <span className="score">{course.rating}</span>
                <span className="stars">★★★★★</span>
                <span className="sep">|</span>
                <span className="count">{course.reviewCount}+ học viên đã hoàn thành khóa học</span>
              </div>

              <div className="cd-pills">
                {courses.map((item) => (
                  <button
                    key={item.id}
                    type="button"
                    className={item.id === course.id ? "is-active" : undefined}
                    onClick={() => onOpenCourse(item.id)}
                  >
                    {item.shortName}
                  </button>
                ))}
              </div>

              <div className="cd-core-benefits">
                {detailContent.core_benefits.map((item) => (
                  <div key={item}>
                    <span>✓</span>
                    <em>{item}</em>
                  </div>
                ))}
              </div>

              <div className="cd-hero-actions">
                <button type="button" className="cd-btn cd-btn-coral" onClick={() => scrollToSection("detail-register-form")}>
                  Đăng ký tư vấn khóa học này
                </button>
                <button type="button" className="cd-btn cd-btn-outline" onClick={openPlacementTest}>
                  Làm bài test xác định trình độ
                </button>
              </div>
            </div>

            <aside className="cd-summary">
              <div className="cd-summary-card">
                <div className="cd-summary-head">
                  <svg viewBox="0 0 100 100" fill="currentColor" aria-hidden>
                    <circle cx="50" cy="50" r="45" />
                  </svg>
                  <p>Thông tin tóm tắt khóa học</p>
                  <h2>{course.name}</h2>
                </div>
                <div className="cd-summary-body">
                  <div className="cd-summary-rows">
                    <div>
                      <span>Đầu vào:</span>
                      <b>{course.inputBand}</b>
                    </div>
                    <div>
                      <span>Mục tiêu đầu ra:</span>
                      <b className="jade">{course.outputBand}</b>
                    </div>
                    <div>
                      <span>Thời lượng:</span>
                      <strong>{course.duration}</strong>
                    </div>
                    <div>
                      <span>Lịch & giờ học:</span>
                      <strong>{course.scheduleDetail}</strong>
                    </div>
                    <div>
                      <span>Hình thức học:</span>
                      <strong>{course.format}</strong>
                    </div>
                    <div>
                      <span>Sĩ số lớp:</span>
                      <b className="forest">{course.classSize}</b>
                    </div>
                  </div>

                  <div className="cd-price-box">
                    <div>
                      <span>{course.promoLabel || detailContent.promo_label}</span>
                      <strong>{course.promoPrice}</strong>
                    </div>
                    <div className="right">
                      <s>
                        {detailContent.promo_listed_prefix} {course.originalPrice}
                      </s>
                      <em>{detailContent.promo_save_label}</em>
                    </div>
                  </div>

                  <button type="button" className="cd-btn cd-btn-coral cd-btn-block" onClick={() => scrollToSection("detail-register-form")}>
                    {detailContent.promo_cta_label}
                  </button>
                </div>
              </div>
            </aside>
          </div>
        </div>
      </section>

      <div className="cd-anchors">
        <div className="cd-shell">
          <div className="cd-anchors-row no-scrollbar">
            {detailContent.anchors.map((anchor) => (
              <button
                key={anchor.id}
                type="button"
                className={`detail-anchor-tab${activeAnchor === anchor.id ? " anchor-tab-active" : ""}`}
                onClick={() => scrollToSection(anchor.id)}
              >
                {anchor.label}
              </button>
            ))}
          </div>
        </div>
      </div>

      <div className="cd-shell cd-main-wrap">
        <div className="cd-layout">
          <div className="cd-main">
            <section id="detail-audience" className="cd-section">
              <div className="cd-section-head">
                <SectionIcon d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                <h2>
                  Khóa học này <span>dành cho ai?</span>
                </h2>
              </div>

              <div className="cd-card">
                <p className="cd-body-text">{course.targetAudience}</p>
                <div className="cd-io">
                  <div className="cd-io-box">
                    <span>Trình độ đầu vào</span>
                    <b>{course.inputBand}</b>
                  </div>
                  <div className="cd-io-arrow">➔</div>
                  <div className="cd-io-box out">
                    <span>Mục tiêu đầu ra</span>
                    <b>{course.outputBand}</b>
                  </div>
                </div>
              </div>

              <div className="cd-signs">
                <p>3 dấu hiệu cho thấy bạn nên đăng ký {course.name} ngay:</p>
                <ul>
                  {course.signsToJoin.map((item) => (
                    <li key={item}>
                      <span>●</span>
                      <em>{item}</em>
                    </li>
                  ))}
                </ul>
              </div>
            </section>

            <section id="detail-outcomes" className="cd-section">
              <div className="cd-section-head">
                <SectionIcon d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                <h2>
                  <span>Mục tiêu đầu ra</span> khóa học
                </h2>
              </div>
              <p className="cd-lead">{course.outcomeIntro}</p>

              {course.outcomeType === "skills" && course.skillOutcomes ? (
                <div className="cd-skills">
                  {course.skillOutcomes.map((skill) => (
                    <div key={skill.skill} className={`cd-skill ${SKILL_STYLES[skill.color] || "tone-emerald"}`}>
                      <div className="cd-skill-head">
                        <div className="left">
                          <div className="icon">{SKILL_ICONS[skill.skill]}</div>
                          <h4>IELTS {skill.skill}</h4>
                        </div>
                        <span>{skill.badge}</span>
                      </div>
                      <ul>
                        {skill.points.map((point) => (
                          <li key={point}>
                            <span>✓</span>
                            <em>{point}</em>
                          </li>
                        ))}
                      </ul>
                    </div>
                  ))}
                </div>
              ) : (
                <div className="cd-outcomes">
                  {(course.outcomes || []).map((item, index) => (
                    <div key={item}>
                      <b>0{index + 1}</b>
                      <p>{item}</p>
                    </div>
                  ))}
                </div>
              )}
            </section>

            <section id="detail-curriculum" className="cd-section">
              <div className="cd-section-head tight">
                <SectionIcon d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                <h2>
                  <span>Nội dung</span> chương trình học
                </h2>
              </div>
              <p className="cd-lead sm">
                Lộ trình {course.duration} được chia thành {course.curriculum.length} giai đoạn bám sát năng lực thực tế, tích hợp bài
                tập trên ICP LMS và thi đánh giá định kỳ.
              </p>

              <div className="cd-modules">
                {course.curriculum.map((rawMod, index) => {
                  const mod = normalizeCurriculumModule(rawMod)
                  const open = openModule === index
                  return (
                    <div key={`${mod.phase}-${index}`} className={`cd-module${open ? " is-open" : ""}`}>
                      <button
                        type="button"
                        aria-expanded={open}
                        onClick={() => {
                          if (open) {
                            setOpenModule(-1)
                          } else {
                            setOpenModule(index)
                            setOpenSection(0)
                          }
                        }}
                      >
                        <strong>{mod.phase}</strong>
                        <div className="cd-module-aside">
                          {mod.sessions ? <span>{mod.sessions}</span> : null}
                          <svg className={open ? "is-open" : undefined} fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M19 9l-7 7-7-7" />
                          </svg>
                        </div>
                      </button>
                      <AnimatePresence initial={false}>
                        {open ? (
                          <motion.div
                            key="module-body"
                            className="cd-module-body"
                            initial={reducedMotion ? false : { height: 0, opacity: 0 }}
                            animate={{ height: "auto", opacity: 1 }}
                            exit={reducedMotion ? undefined : { height: 0, opacity: 0 }}
                            transition={reducedMotion ? { duration: 0 } : accordionTransition}
                          >
                            <div className="cd-module-body-inner">
                              {mod.objectivesHtml ? (
                                <div className="cd-curriculum-block">
                                  <p className="cd-curriculum-label">Mục tiêu:</p>
                                  <div
                                    className="cd-rich-text"
                                    dangerouslySetInnerHTML={{ __html: mod.objectivesHtml }}
                                  />
                                </div>
                              ) : null}

                              {mod.sections.length > 0 ? (
                                <div className="cd-curriculum-block">
                                  <p className="cd-curriculum-label">Nội dung khóa học:</p>
                                  <div className="cd-curriculum-sections">
                                    {mod.sections.map((sec, si) => {
                                      const secOpen = openSection === si
                                      return (
                                        <div
                                          key={`${sec.title}-${si}`}
                                          className={`cd-curriculum-section${secOpen ? " is-open" : ""}`}
                                        >
                                          <button
                                            type="button"
                                            aria-expanded={secOpen}
                                            onClick={() => setOpenSection(secOpen ? -1 : si)}
                                          >
                                            <strong>{sec.title}</strong>
                                            <svg className={secOpen ? "is-open" : undefined} fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M19 9l-7 7-7-7" />
                                            </svg>
                                          </button>
                                          <AnimatePresence initial={false}>
                                            {secOpen && sec.bodyHtml ? (
                                              <motion.div
                                                key="section-body"
                                                className="cd-section-body"
                                                initial={reducedMotion ? false : { height: 0, opacity: 0 }}
                                                animate={{ height: "auto", opacity: 1 }}
                                                exit={reducedMotion ? undefined : { height: 0, opacity: 0 }}
                                                transition={reducedMotion ? { duration: 0 } : accordionTransition}
                                              >
                                                <div
                                                  className="cd-rich-text"
                                                  dangerouslySetInnerHTML={{ __html: sec.bodyHtml }}
                                                />
                                              </motion.div>
                                            ) : null}
                                          </AnimatePresence>
                                        </div>
                                      )
                                    })}
                                  </div>
                                </div>
                              ) : null}
                            </div>
                          </motion.div>
                        ) : null}
                      </AnimatePresence>
                    </div>
                  )
                })}
              </div>

              <div className="cd-materials">
                <h3>Tài liệu & Giáo trình độc quyền IELTS Checkmate</h3>
                <ul>
                  <li>
                    <span>✓</span> Biên soạn chuyên sâu bởi đội ngũ R&D 8.5+ IELTS
                  </li>
                  <li>
                    <span>✓</span> Cập nhật đề thi thật & xu hướng ra đề mới nhất 2026
                  </li>
                  <li>
                    <span>✓</span> Cá nhân hóa bài tập bổ trợ theo điểm yếu học viên
                  </li>
                  <li>
                    <span>✓</span> Đồng bộ 100% học liệu & ghi chú trên ICP LMS
                  </li>
                </ul>
              </div>
            </section>

            <section id="detail-benefits" className="cd-section">
              <div className="cd-section-head">
                <SectionIcon d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                <h2>
                  Quyền lợi học viên & <span>Hệ sinh thái ICP</span>
                </h2>
              </div>

              <div className="cd-benefit-grid">
                {[
                  ["8.0+", "mint", "Giảng viên 8.0+ IELTS", "Giàu kinh nghiệm thực chiến, theo sát từng học viên và sửa lỗi trực tiếp ngay trong lớp Zoom."],
                  ["AI", "coral", "AI Speaking theo âm vị", "Chấm điểm phát âm IPA, trọng âm, ngữ điệu và độ trôi chảy 24/7 giúp luyện nói tự tin mỗi ngày."],
                  ["WR", "mint", "Chấm chữa Writing chi tiết", "Kết hợp AI gợi ý nhanh và Giảng viên chấm chữa sâu từng luận điểm theo 4 tiêu chí IELTS."],
                  ["LMS", "mint", "ICP LMS lưu trữ tập trung", "Lưu toàn bộ video record buổi học, bài tập về nhà, nhận xét và biểu đồ tiến bộ rõ ràng."],
                  ["CBT", "mint", "IELTS Virtual Test Room", "Phòng thi thử mô phỏng chuẩn giao diện thi máy tính thật, đồng bộ thời gian giúp quen áp lực."],
                  ["✓", "forest", "Cam kết đầu ra văn bản", "Bảo vệ quyền lợi học viên tối đa với chính sách học lại & phụ đạo miễn phí nếu chưa đạt Band."],
                ].map(([badge, tone, title, desc]) => (
                  <div key={title}>
                    <span className={`tone-${tone}`}>{badge}</span>
                    <h4>{title}</h4>
                    <p>{desc}</p>
                  </div>
                ))}
              </div>

              <div className="cd-info-table">
                <div className="head">Thông tin chuẩn hóa lớp học IELTS Checkmate 2026–2027</div>
                <div className="row">
                  <div className="label">Hình thức học</div>
                  <div className="value">{course.format}</div>
                </div>
                <div className="row">
                  <div className="label">Sĩ số tối ưu</div>
                  <div className="value">{course.classSize} (Tương tác cao, giảng viên kèm sát từng học viên)</div>
                </div>
                <div className="row">
                  <div className="label">Thi thử định kỳ</div>
                  <div className="value">Không giới hạn trên phòng thi IELTS Virtual Test Room</div>
                </div>
                <div className="row">
                  <div className="label">Chấm bài thực hành</div>
                  <div className="value">Giảng viên chuyên môn 8.0+ kết hợp công nghệ AI Speaking & AI Writing</div>
                </div>
              </div>
            </section>

            <section id="detail-schedule" className="cd-section">
              <div className="cd-section-head between">
                <div className="cd-section-head">
                  <SectionIcon d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  <h2>
                    Lịch khai giảng <span>{course.shortName}</span>
                  </h2>
                </div>
                <span className="cd-chip">Tháng 12/2026 & 01/2027</span>
              </div>

              <div className="cd-schedule-table-wrap">
                <div>
                  <table className="cd-schedule-table">
                    <thead>
                      <tr>
                        <th>Mã lớp</th>
                        <th>Lịch học</th>
                        <th>Giờ học</th>
                        <th>Khai giảng</th>
                        <th>Tình trạng</th>
                        <th className="right">Đăng ký</th>
                      </tr>
                    </thead>
                    <tbody>
                      {course.schedules.map((item) => (
                        <tr key={item.code}>
                          <td className="code">{item.code}</td>
                          <td>{item.days}</td>
                          <td className="time">{item.time}</td>
                          <td className="date">{item.startDate}</td>
                          <td>
                            <span className={`cd-seat status-${item.status}`}>{item.seats}</span>
                          </td>
                          <td className="right">
                            <button
                              type="button"
                              className="cd-btn-mini"
                              onClick={() => selectClass(item.code, `${item.days} (${item.time})`)}
                            >
                              Đăng ký lớp này
                            </button>
                          </td>
                        </tr>
                      ))}
                    </tbody>
                  </table>
                </div>
              </div>
            </section>

            <section id="detail-tuition" className="cd-section">
              <div className="cd-section-head">
                <SectionIcon d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                <h2>
                  Học phí & <span>Gói lộ trình ưu đãi</span>
                </h2>
              </div>

              <div className="cd-tuition-grid">
                <div className="cd-tuition-card">
                  <div>
                    <span className="pack">Gói Tiêu Chuẩn (1 khóa)</span>
                    <h3>{course.name}</h3>
                    <div className="price">
                      <s>{course.originalPrice}</s>
                      <div>
                        <strong>{course.promoPrice}</strong>
                        <em>/ trọn khóa {course.duration}</em>
                      </div>
                    </div>
                    <ul>
                      <li>
                        <span>✓</span> Học trực tiếp Zoom ({course.classSize})
                      </li>
                      <li>
                        <span>✓</span> Tài khoản ICP LMS + AI Speaking/Writing
                      </li>
                      <li>
                        <span>✓</span> Trọn bộ giáo trình & Video Record HD
                      </li>
                      <li>
                        <span>✓</span> Thi thử Virtual Test Room không giới hạn
                      </li>
                    </ul>
                  </div>
                  <button
                    type="button"
                    className="cd-btn cd-btn-outline-forest"
                    onClick={() => selectPackage(`Gói Tiêu Chuẩn — ${course.name}`)}
                  >
                    Đăng ký gói tiêu chuẩn
                  </button>
                </div>

                <div className="cd-tuition-card combo">
                  <span className="ribbon">Tiết kiệm nhất</span>
                  <div>
                    <span className="pack">Gói Combo Lộ Trình</span>
                    <h3>
                      {course.name} + {nextCourse?.shortName || "chặng tiếp theo"}
                    </h3>
                    <div className="price">
                      <span className="hint">Ưu đãi ghép lộ trình liên tiếp</span>
                      <strong>Giảm thêm 15%</strong>
                    </div>
                    <ul>
                      <li>
                        <span>✓</span> Toàn bộ quyền lợi của Gói Tiêu Chuẩn
                      </li>
                      <li>
                        <span>✓</span> {course.comboSavings}
                      </li>
                      <li>
                        <span>✓</span> Tặng tài khoản luyện đề VIP Virtual Test Room 12 tháng
                      </li>
                      <li>
                        <span>✓</span> Bảo lưu linh hoạt & Cam kết đầu ra toàn lộ trình
                      </li>
                    </ul>
                  </div>
                  <button
                    type="button"
                    className="cd-btn cd-btn-coral"
                    onClick={() =>
                      selectPackage(
                        `Gói Combo Lộ Trình (${course.name} + ${nextCourse?.name || "chặng tiếp theo"})`
                      )
                    }
                  >
                    Nhận báo giá Combo ưu đãi 15%
                  </button>
                </div>
              </div>
            </section>

            <section id="detail-register-form" className="cd-section">
              <div className="cd-form-card">
                <div className="cd-form-intro">
                  <span>Đăng ký giữ suất ưu đãi</span>
                  <h2>Đăng ký tư vấn khóa {course.name}</h2>
                  <p>
                    Chuyên viên IELTS Checkmate sẽ gửi giáo trình mẫu, lịch test đầu vào miễn phí và giữ mức học phí ưu đãi{" "}
                    <strong>{course.promoPrice}</strong> cho bạn.
                  </p>
                </div>

                {submitted ? (
                  <div className="cd-success">
                    <h3>Đã tiếp nhận yêu cầu tư vấn!</h3>
                    <p>Đội ngũ học thuật sẽ liên hệ qua Zalo/SĐT trong vòng 2 giờ làm việc.</p>
                  </div>
                ) : (
                  <form className="cd-form" onSubmit={handleMainSubmit}>
                    <div className="grid2">
                      <label>
                        Họ và tên *
                        <input
                          required
                          value={form.name}
                          onChange={(e) => setForm((prev) => ({ ...prev, name: e.target.value }))}
                          placeholder="Nhập họ tên của bạn"
                        />
                      </label>
                      <label>
                        Số điện thoại / Zalo *
                        <input
                          required
                          value={form.phone}
                          onChange={(e) => setForm((prev) => ({ ...prev, phone: e.target.value }))}
                          placeholder="09xx xxx xxx"
                        />
                      </label>
                    </div>
                    <div className="grid2">
                      <label>
                        Khóa học đang chọn
                        <input readOnly value={`${course.name} (${course.bandRange})`} className="is-readonly" />
                      </label>
                      <label>
                        Mã lớp / Gói ưu đãi mong muốn
                        <input
                          value={form.classCode}
                          onChange={(e) => setForm((prev) => ({ ...prev, classCode: e.target.value }))}
                          placeholder={`VD: ${course.schedules[0]?.code || "FD-2612A"} hoặc Gói Combo`}
                        />
                      </label>
                    </div>
                    <label>
                      Ghi chú thêm (Thời gian muốn học thử, câu hỏi riêng...)
                      <textarea
                        rows={2}
                        value={form.note}
                        onChange={(e) => setForm((prev) => ({ ...prev, note: e.target.value }))}
                        placeholder="VD: Em muốn học thử tối thứ 4 tuần này..."
                      />
                    </label>
                    <button type="submit" className="cd-btn cd-btn-coral cd-btn-block" disabled={isSubmitting}>
                      {isSubmitting ? "Đang gửi..." : "Hoàn tất đăng ký tư vấn & Nhận ưu đãi"}
                    </button>
                  </form>
                )}
              </div>
            </section>

            <section id="detail-faq" className="cd-section">
              <h2 className="cd-faq-title">Câu hỏi thường gặp</h2>
              <div className="cd-faqs">
                {detailContent.faqs.map((faq, index) => {
                  const open = openFaq === index
                  return (
                    <div key={faq.q} className={`cd-faq${open ? " is-open" : ""}`}>
                      <button type="button" aria-expanded={open} onClick={() => setOpenFaq(open ? -1 : index)}>
                        <span>
                          {index + 1}. {faq.q}
                        </span>
                        <svg className={open ? "is-open" : undefined} fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M19 9l-7 7-7-7" />
                        </svg>
                      </button>
                      <AnimatePresence initial={false}>
                        {open ? (
                          <motion.div
                            key="faq-body"
                            className="cd-faq-body"
                            initial={reducedMotion ? false : { height: 0, opacity: 0 }}
                            animate={{ height: "auto", opacity: 1 }}
                            exit={reducedMotion ? undefined : { height: 0, opacity: 0 }}
                            transition={reducedMotion ? { duration: 0 } : accordionTransition}
                          >
                            <div className="cd-faq-body-inner">{faq.a}</div>
                          </motion.div>
                        ) : null}
                      </AnimatePresence>
                    </div>
                  )
                })}
              </div>
            </section>
          </div>

          <aside className="cd-sidebar">
            <div className="cd-sidebar-card">
              <div className="cd-sidebar-head">
                <h3>Đăng ký học thử miễn phí</h3>
                <span>Online</span>
              </div>
              <p className="cd-sidebar-course">
                Khóa:{" "}
                <strong>
                  {course.name} ({course.bandRange})
                </strong>
              </p>

              {sidebarSubmitted ? (
                <div className="cd-success compact">
                  <h3>Đã gửi yêu cầu!</h3>
                  <p>Chúng tôi sẽ liên hệ sớm.</p>
                </div>
              ) : (
                <form className="cd-sidebar-form" onSubmit={handleSidebarSubmit}>
                  <input
                    required
                    value={sidebarForm.name}
                    onChange={(e) => setSidebarForm((prev) => ({ ...prev, name: e.target.value }))}
                    placeholder="Họ và tên *"
                  />
                  <input
                    required
                    value={sidebarForm.phone}
                    onChange={(e) => setSidebarForm((prev) => ({ ...prev, phone: e.target.value }))}
                    placeholder="Số điện thoại liên hệ *"
                  />
                  <textarea
                    rows={2}
                    value={sidebarForm.note}
                    onChange={(e) => setSidebarForm((prev) => ({ ...prev, note: e.target.value }))}
                    placeholder="Ghi chú thêm (VD: thời gian học thử)"
                  />
                  <button type="submit" className="cd-btn cd-btn-coral cd-btn-block" disabled={sidebarSubmitting}>
                    {sidebarSubmitting ? "Đang gửi..." : "Đăng ký tư vấn — Trải nghiệm học thử"}
                  </button>
                  <button type="button" className="cd-btn cd-btn-mint cd-btn-block" onClick={openDialog}>
                    Kiểm tra trình độ đầu vào
                  </button>
                </form>
              )}

              <div className="cd-hotline">
                <p>Tư vấn nhanh (8:00 – 21:00)</p>
                <div>
                  <span>Hotline học vụ</span>
                  <b>1900 6868</b>
                </div>
                <div>
                  <span>Ms. Linh (Tư vấn IELTS)</span>
                  <b>0988 656 202</b>
                </div>
                <div>
                  <span>Ms. Thảo (Xếp lịch Test)</span>
                  <b>0946 867 199</b>
                </div>
              </div>
            </div>

            <div className="cd-promise">
              <p>Cam kết chất lượng IELTS Checkmate</p>
              <ul>
                <li>
                  <span>✓</span> Kiểm tra đầu vào chính xác & miễn phí
                </li>
                <li>
                  <span>✓</span> Học thử khách quan tại lớp cùng trình độ
                </li>
                <li>
                  <span>✓</span> Cam kết đầu ra Zero-risk: Đào tạo lại miễn phí
                </li>
              </ul>
            </div>
          </aside>
        </div>

        <section className="cd-related">
          <div className="cd-related-head">
            <div>
              <span>Gợi ý lộ trình nối tiếp</span>
              <h2>Các khóa học liên quan & Chặng tiếp theo</h2>
            </div>
            <button type="button" onClick={onBack}>
              Xem tất cả {courses.length} khóa →
            </button>
          </div>
          <div className="cd-related-grid">
            {related.map((item, index) => (
              <button key={item.id} type="button" className="cd-related-card" onClick={() => onOpenCourse(item.id)}>
                <div>
                  <div className="top">
                    <span className={index === 0 ? "next" : undefined}>
                      {index === 0 ? "Chặng tiếp theo gợi ý" : item.groupLabel}
                    </span>
                    <em>{item.bandRange}</em>
                  </div>
                  <h3>{item.name}</h3>
                  <p>{item.tagline}</p>
                </div>
                <div className="foot">
                  <b>
                    {item.promoPrice} <small>• {item.duration}</small>
                  </b>
                  <strong>Xem chi tiết →</strong>
                </div>
              </button>
            ))}
          </div>
        </section>
      </div>

      <div className="cd-toast-stack" aria-live="polite">
        {toasts.map((toast) => (
          <div key={toast.id} className={`cd-toast is-${toast.type}`}>
            <span className="cd-toast-icon">{toast.type === "success" ? "✓" : "!"}</span>
            <p>{toast.message}</p>
            <button type="button" onClick={() => dismissToast(toast.id)} aria-label="Đóng">
              ✕
            </button>
          </div>
        ))}
      </div>
    </div>
  )
}
