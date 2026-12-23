"use client"

import React, { FormEvent, useCallback, useEffect, useMemo, useRef, useState } from "react"
import { AnimatePresence, motion } from "framer-motion"
import { useContentSection, useCourseById, useCourses } from "@/content"
import { api } from "@/api/api"
import { useDialog } from "@/contexts/DialogContext"
import { normalizeCurriculumModule } from "@/data/courses"
import { fillMarkedTitle, fillTemplate } from "@/content/fillTemplate"
import { usePrefersReducedMotion } from "./motion"

function needsTitleSpace(left: string, right: string) {
  if (!left || !right) return false
  if (/\s$/.test(left) || /^\s/.test(right)) return false
  if (/^[,.;:!?%)\]}]/.test(right)) return false
  if (/[(\[{]$/.test(left)) return false
  return true
}

function MarkedHeading({ before, mark, after }: { before: string; mark: string; after: string }) {
  return (
    <h2>
      {before}
      {mark && needsTitleSpace(before, mark) ? " " : null}
      {mark ? <span>{mark}</span> : null}
      {needsTitleSpace(mark || before, after) ? " " : null}
      {after}
    </h2>
  )
}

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
  const { openPlacementTest } = useDialog()
  const reducedMotion = usePrefersReducedMotion()
  // Curriculum accordions toggle independently; the first item is open by default.
  const [moduleToggles, setModuleToggles] = useState<Record<number, boolean>>({})
  const [sectionToggles, setSectionToggles] = useState<Record<string, boolean>>({})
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
    setModuleToggles({})
    setSectionToggles({})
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
          <p>{detailContent.missing_message}</p>
          <button type="button" className="cd-btn cd-btn-emerald" onClick={onBack}>
            {detailContent.missing_back}
          </button>
        </div>
      </div>
    )
  }

  const nextFallback = detailContent.tuition_next_fallback
  const courseVars = {
    name: course.name,
    shortName: course.shortName,
    bandRange: course.bandRange,
    duration: course.duration,
    phases: course.curriculum.length,
    promoPrice: course.promoPrice,
    format: course.format,
    classSize: course.classSize,
    comboSavings: course.comboSavings,
    code: course.schedules[0]?.code || "FD-2612A",
    count: course.signsToJoin.length,
    nextShort: nextCourse?.shortName || nextFallback,
    nextName: nextCourse?.name || nextFallback,
  }

  const summaryValue = (key: string) => {
    const map: Record<string, string> = {
      inputBand: course.inputBand,
      outputBand: course.outputBand,
      duration: course.duration,
      scheduleDetail: course.scheduleDetail,
      format: course.format,
      classSize: course.classSize,
    }
    return map[key] || ""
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
      showToast(detailContent.form_validation, "error")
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
        fillTemplate(detailContent.form_toast_success, {
          ...courseVars,
          person: form.name.trim(),
          phone: form.phone.trim(),
        }),
        "success"
      )
    } catch (error: any) {
      showToast(error?.message || detailContent.form_toast_error, "error")
    } finally {
      setIsSubmitting(false)
    }
  }

  const handleSidebarSubmit = async (event: FormEvent) => {
    event.preventDefault()
    if (!sidebarForm.name.trim() || !sidebarForm.phone.trim()) {
      showToast(detailContent.form_validation, "error")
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
        fillTemplate(detailContent.form_toast_success, {
          ...courseVars,
          person: sidebarForm.name.trim(),
          phone: sidebarForm.phone.trim(),
        }),
        "success"
      )
    } catch (error: any) {
      showToast(error?.message || detailContent.form_toast_error, "error")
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
    showToast(fillTemplate(detailContent.toast_class_selected, { code }), "success")
  }

  const selectPackage = (label: string) => {
    setForm((prev) => ({ ...prev, classCode: label }))
    scrollToSection("detail-register-form")
    showToast(fillTemplate(detailContent.toast_package_selected, { label }), "success")
  }

  return (
    <div className="course-detail-view view-transition">
      <div className="cd-breadcrumb">
        <div className="cd-shell">
          <nav>
            <button type="button" onClick={onBack}>
              {detailContent.breadcrumb_home}
            </button>
            <span>›</span>
            <button type="button" onClick={onBack}>
              {detailContent.breadcrumb_courses}
            </button>
            <span>›</span>
            <span className="cd-crumb-mid">{course.groupLabel}</span>
            <span>›</span>
            <strong>{course.name}</strong>
          </nav>
          <button type="button" className="cd-back" onClick={onBack}>
            {detailContent.breadcrumb_back}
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
                {course.isBestSeller ? <span className="cd-badge coral">{detailContent.hero_best_seller}</span> : null}
              </div>

              <h1>
                {detailContent.hero_course_prefix}
                {course.name} <span>({course.bandRange})</span>
              </h1>
              <p className="cd-tagline">{course.tagline}</p>

              <div className="cd-rating">
                <span className="score">{course.rating}</span>
                <span className="stars">★★★★★</span>
                <span className="sep">|</span>
                <span className="count">
                  {course.reviewCount}
                  {detailContent.hero_review_suffix}
                </span>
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
                  {detailContent.hero_cta_consult}
                </button>
                <button type="button" className="cd-btn cd-btn-outline" onClick={openPlacementTest}>
                  {detailContent.hero_cta_placement}
                </button>
              </div>
            </div>

            <aside className="cd-summary">
              <div className="cd-summary-card">
                <div className="cd-summary-head">
                  <svg viewBox="0 0 100 100" fill="currentColor" aria-hidden>
                    <circle cx="50" cy="50" r="45" />
                  </svg>
                  <p>{detailContent.summary_title}</p>
                  <h2>{course.name}</h2>
                </div>
                <div className="cd-summary-body">
                  <div className="cd-summary-rows">
                    {detailContent.summary_rows.map((row) => {
                      const value = summaryValue(row.key)
                      const emphasis = row.key === "outputBand" ? "jade" : row.key === "classSize" ? "forest" : undefined
                      return (
                        <div key={row.key}>
                          <span>{row.label}</span>
                          {emphasis ? <b className={emphasis}>{value}</b> : <strong>{value}</strong>}
                        </div>
                      )
                    })}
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
                <MarkedHeading {...fillMarkedTitle(detailContent.audience_title, courseVars)} />
              </div>

              <div className="cd-card">
                <p className="cd-body-text">{course.targetAudience}</p>
                <div className="cd-io">
                  <div className="cd-io-box">
                    <span>{detailContent.io_input_label}</span>
                    <b>{course.inputBand}</b>
                  </div>
                  <div className="cd-io-arrow">➔</div>
                  <div className="cd-io-box out">
                    <span>{detailContent.io_output_label}</span>
                    <b>{course.outputBand}</b>
                  </div>
                </div>
              </div>

              <div className="cd-signs">
                <p>{fillTemplate(detailContent.signs_intro, courseVars)}</p>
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
                <MarkedHeading {...fillMarkedTitle(detailContent.outcomes_title, courseVars)} />
              </div>
              <p className="cd-lead">{course.outcomeIntro}</p>

              {!!course.skillOutcomes?.length && (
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
              )}

              {!!course.outcomes?.length && (
                <div className="cd-outcomes">
                  {course.outcomes.map((item, index) => (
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
                <MarkedHeading {...fillMarkedTitle(detailContent.curriculum_title, courseVars)} />
              </div>
              <p className="cd-lead sm">{fillTemplate(detailContent.curriculum_lead, courseVars)}</p>

              <div className="cd-modules">
                {course.curriculum.map((rawMod, index) => {
                  const mod = normalizeCurriculumModule(rawMod)
                  const open = moduleToggles[index] ?? index === 0
                  return (
                    <div key={`${mod.phase}-${index}`} className={`cd-module${open ? " is-open" : ""}`}>
                      <button
                        type="button"
                        aria-expanded={open}
                        onClick={() => setModuleToggles((prev) => ({ ...prev, [index]: !open }))}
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
                                  <p className="cd-curriculum-label">{detailContent.curriculum_objectives_label}</p>
                                  <div
                                    className="cd-rich-text"
                                    dangerouslySetInnerHTML={{ __html: mod.objectivesHtml }}
                                  />
                                </div>
                              ) : null}

                              {mod.sections.length > 0 ? (
                                <div className="cd-curriculum-block">
                                  <p className="cd-curriculum-label">{detailContent.curriculum_content_label}</p>
                                  <div className="cd-curriculum-sections">
                                    {mod.sections.map((sec, si) => {
                                      const secKey = `${index}-${si}`
                                      const secOpen = sectionToggles[secKey] ?? si === 0
                                      return (
                                        <div
                                          key={`${sec.title}-${si}`}
                                          className={`cd-curriculum-section${secOpen ? " is-open" : ""}`}
                                        >
                                          <button
                                            type="button"
                                            aria-expanded={secOpen}
                                            onClick={() => setSectionToggles((prev) => ({ ...prev, [secKey]: !secOpen }))}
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

              {detailContent.materials_items?.length ? (
                <div className="cd-materials">
                  <h3>{detailContent.materials_title}</h3>
                  <ul>
                    {detailContent.materials_items.map((item) => (
                      <li key={item}>
                        <span>✓</span> {item}
                      </li>
                    ))}
                  </ul>
                </div>
              ) : null}
            </section>

            <section id="detail-benefits" className="cd-section">
              <div className="cd-section-head">
                <SectionIcon d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                <MarkedHeading {...fillMarkedTitle(detailContent.benefits_title, courseVars)} />
              </div>

              <div className="cd-benefit-grid">
                {detailContent.benefits_cards.map((card) => (
                  <div key={card.title}>
                    <span className={`tone-${card.tone}`}>{card.badge}</span>
                    <h4>{card.title}</h4>
                    <p>{card.desc}</p>
                  </div>
                ))}
              </div>

              <div className="cd-info-table">
                <div className="head">{detailContent.info_table_title}</div>
                {detailContent.info_table_rows.map((row) => (
                  <div className="row" key={row.label}>
                    <div className="label">{row.label}</div>
                    <div className="value">{fillTemplate(row.value, courseVars)}</div>
                  </div>
                ))}
              </div>
            </section>

            <section id="detail-schedule" className="cd-section">
              <div className="cd-section-head between">
                <div className="cd-section-head">
                  <SectionIcon d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  <MarkedHeading {...fillMarkedTitle(detailContent.schedule_title, courseVars)} />
                </div>
                {detailContent.schedule_chip ? <span className="cd-chip">{detailContent.schedule_chip}</span> : null}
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
                              {detailContent.schedule_register_cta}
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
                <MarkedHeading {...fillMarkedTitle(detailContent.tuition_title, courseVars)} />
              </div>

              <div className="cd-tuition-grid">
                <div className="cd-tuition-card">
                  <div>
                    <span className="pack">{detailContent.tuition_standard_pack}</span>
                    <h3>{course.name}</h3>
                    <div className="price">
                      <s>{course.originalPrice}</s>
                      <div>
                        <strong>{course.promoPrice}</strong>
                        <em>{fillTemplate(detailContent.tuition_standard_per, courseVars)}</em>
                      </div>
                    </div>
                    <ul>
                      {detailContent.tuition_standard_items.map((item) => (
                        <li key={item}>
                          <span>✓</span> {fillTemplate(item, courseVars)}
                        </li>
                      ))}
                    </ul>
                  </div>
                  <button
                    type="button"
                    className="cd-btn cd-btn-outline-forest"
                    onClick={() => selectPackage(fillTemplate(detailContent.tuition_standard_select, courseVars))}
                  >
                    {detailContent.tuition_standard_cta}
                  </button>
                </div>

                <div className="cd-tuition-card combo">
                  <span className="ribbon">{detailContent.tuition_combo_ribbon}</span>
                  <div>
                    <span className="pack">{detailContent.tuition_combo_pack}</span>
                    <h3>{fillTemplate(detailContent.tuition_combo_title, courseVars)}</h3>
                    <div className="price">
                      <span className="hint">{detailContent.tuition_combo_hint}</span>
                      <strong>{detailContent.tuition_combo_discount}</strong>
                    </div>
                    <ul>
                      {detailContent.tuition_combo_items.map((item) => (
                        <li key={item}>
                          <span>✓</span> {fillTemplate(item, courseVars)}
                        </li>
                      ))}
                    </ul>
                  </div>
                  <button
                    type="button"
                    className="cd-btn cd-btn-coral"
                    onClick={() => selectPackage(fillTemplate(detailContent.tuition_combo_select, courseVars))}
                  >
                    {detailContent.tuition_combo_cta}
                  </button>
                </div>
              </div>
            </section>

            <section id="detail-register-form" className="cd-section">
              <div className="cd-form-card">
                <div className="cd-form-intro">
                  <span>{detailContent.form_kicker}</span>
                  <h2>{fillTemplate(detailContent.form_title, courseVars)}</h2>
                  <p>{fillTemplate(detailContent.form_description, courseVars)}</p>
                </div>

                {submitted ? (
                  <div className="cd-success">
                    <h3>{detailContent.form_success_title}</h3>
                    <p>{detailContent.form_success_body}</p>
                  </div>
                ) : (
                  <form className="cd-form" onSubmit={handleMainSubmit}>
                    <div className="grid2">
                      <label>
                        {detailContent.form_label_name}
                        <input
                          required
                          value={form.name}
                          onChange={(e) => setForm((prev) => ({ ...prev, name: e.target.value }))}
                          placeholder={detailContent.form_placeholder_name}
                        />
                      </label>
                      <label>
                        {detailContent.form_label_phone}
                        <input
                          required
                          value={form.phone}
                          onChange={(e) => setForm((prev) => ({ ...prev, phone: e.target.value }))}
                          placeholder={detailContent.form_placeholder_phone}
                        />
                      </label>
                    </div>
                    <div className="grid2">
                      <label>
                        {detailContent.form_label_course}
                        <input readOnly value={`${course.name} (${course.bandRange})`} className="is-readonly" />
                      </label>
                      <label>
                        {detailContent.form_label_class}
                        <input
                          value={form.classCode}
                          onChange={(e) => setForm((prev) => ({ ...prev, classCode: e.target.value }))}
                          placeholder={fillTemplate(detailContent.form_placeholder_class, courseVars)}
                        />
                      </label>
                    </div>
                    <label>
                      {detailContent.form_label_note}
                      <textarea
                        rows={2}
                        value={form.note}
                        onChange={(e) => setForm((prev) => ({ ...prev, note: e.target.value }))}
                        placeholder={detailContent.form_placeholder_note}
                      />
                    </label>
                    <button type="submit" className="cd-btn cd-btn-coral cd-btn-block" disabled={isSubmitting}>
                      {isSubmitting ? detailContent.form_submitting : detailContent.form_submit}
                    </button>
                  </form>
                )}
              </div>
            </section>

            <section id="detail-faq" className="cd-section">
              <h2 className="cd-faq-title">{detailContent.faq_title}</h2>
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
                <h3>{detailContent.sidebar_title}</h3>
                <span>{detailContent.sidebar_badge}</span>
              </div>
              <p className="cd-sidebar-course">
                {detailContent.sidebar_course_prefix}{" "}
                <strong>
                  {course.name} ({course.bandRange})
                </strong>
              </p>

              {sidebarSubmitted ? (
                <div className="cd-success compact">
                  <h3>{detailContent.sidebar_success_title}</h3>
                  <p>{detailContent.sidebar_success_body}</p>
                </div>
              ) : (
                <form className="cd-sidebar-form" onSubmit={handleSidebarSubmit}>
                  <input
                    required
                    value={sidebarForm.name}
                    onChange={(e) => setSidebarForm((prev) => ({ ...prev, name: e.target.value }))}
                    placeholder={detailContent.sidebar_placeholder_name}
                  />
                  <input
                    required
                    value={sidebarForm.phone}
                    onChange={(e) => setSidebarForm((prev) => ({ ...prev, phone: e.target.value }))}
                    placeholder={detailContent.sidebar_placeholder_phone}
                  />
                  <textarea
                    rows={2}
                    value={sidebarForm.note}
                    onChange={(e) => setSidebarForm((prev) => ({ ...prev, note: e.target.value }))}
                    placeholder={detailContent.sidebar_placeholder_note}
                  />
                  <button type="submit" className="cd-btn cd-btn-coral cd-btn-block" disabled={sidebarSubmitting}>
                    {sidebarSubmitting ? detailContent.sidebar_submitting : detailContent.sidebar_submit}
                  </button>
                  <button type="button" className="cd-btn cd-btn-mint cd-btn-block" onClick={openPlacementTest}>
                    {detailContent.sidebar_placement_cta}
                  </button>
                </form>
              )}

              {detailContent.sidebar_hotlines?.length ? (
                <div className="cd-hotline">
                  {detailContent.sidebar_hotline_title ? <p>{detailContent.sidebar_hotline_title}</p> : null}
                  {detailContent.sidebar_hotlines.map((item) => (
                    <div key={`${item.label}-${item.phone}`}>
                      <span>{item.label}</span>
                      <b>
                        <a href={`tel:${item.phone.replace(/\s+/g, "")}`}>{item.phone}</a>
                      </b>
                    </div>
                  ))}
                </div>
              ) : null}
            </div>

            {detailContent.sidebar_promise_items?.length ? (
              <div className="cd-promise">
                {detailContent.sidebar_promise_title ? <p>{detailContent.sidebar_promise_title}</p> : null}
                <ul>
                  {detailContent.sidebar_promise_items.map((item) => (
                    <li key={item}>
                      <span>✓</span> {item}
                    </li>
                  ))}
                </ul>
              </div>
            ) : null}
          </aside>
        </div>

        <section className="cd-related">
          <div className="cd-related-head">
            <div>
              <span>{detailContent.related_kicker}</span>
              <h2>{detailContent.related_title}</h2>
            </div>
            <button type="button" onClick={onBack}>
              {fillTemplate(detailContent.related_view_all, { count: courses.length })}
            </button>
          </div>
          <div className="cd-related-grid">
            {related.map((item, index) => (
              <button key={item.id} type="button" className="cd-related-card" onClick={() => onOpenCourse(item.id)}>
                <div>
                  <div className="top">
                    <span className={index === 0 ? "next" : undefined}>
                      {index === 0 ? detailContent.related_next_badge : item.groupLabel}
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
                  <strong>{detailContent.related_detail_cta}</strong>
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
