"use client"

import { useMemo, useRef, useState } from "react"
import { useContentSection, useCourses } from "@/content"
import type { Course } from "@/data/courses"
import { FadeUp, RevealItem, StaggerChildren } from "./motion"

type CourseGroup = "ielts" | "core"
type CourseFilter = "all" | CourseGroup

type CourseExplorerSectionProps = {
  onOpenCourse?: (courseId: string) => void
}

const FILTERS: { id: CourseFilter; label: string }[] = [
  { id: "all", label: "Tất cả khóa học" },
  { id: "ielts", label: "Luyện thi IELTS" },
  { id: "core", label: "Tiếng Anh nền tảng" },
]

/** Pill labels matching HTML sample */
function coursePillLabel(course: Course) {
  if (course.id === "ielts-checkmate") return "★ Checkmate (5.5–6.5)"
  if (course.id === "core-grammar") return "Core Grammar (Ngữ pháp nền tảng)"
  if (course.id === "core-pronunciation") return "Core Pronunciation (Phát âm IPA + AI)"
  if (course.pillLabel) return course.pillLabel
  const band = course.bandRange.replace(/^Band\s+/i, "").replace(/\s+/g, "")
  return `${course.shortName} (${band})`
}

export default function CourseExplorerSection({ onOpenCourse }: CourseExplorerSectionProps) {
  const courses = useCourses()
  const content = useContentSection("courses_ui")
  const [filter, setFilter] = useState<CourseFilter>("all")
  const gridRef = useRef<HTMLDivElement | null>(null)

  const visibleCourses = useMemo(
    () => (filter === "all" ? courses : courses.filter((course) => course.group === filter)),
    [courses, filter]
  )

  /** Same as HTML `filterCourses(filter, scrollToGrid)` */
  const filterCourses = (nextFilter: CourseFilter, scrollToGrid = false) => {
    setFilter(nextFilter)
    if (!scrollToGrid) return
    requestAnimationFrame(() => {
      gridRef.current?.scrollIntoView({ behavior: "smooth", block: "start" })
    })
  }

  /** Same as HTML `navigateToCourse(id)` — open course detail */
  const navigateToCourse = (courseId: string) => {
    onOpenCourse?.(courseId)
  }

  return (
    <section className="section section-mint course-catalog" id="courses">
      <div className="container">
        <FadeUp>
          <div className="section-head">
            <div className="kicker">{content.kicker}</div>
            <h2>{content.title}</h2>
            <p>{content.description}</p>
          </div>
        </FadeUp>

        <StaggerChildren className="course-groups" stagger={0.08}>
          <RevealItem className="course-group-card">
            <div className="course-group-top">
              <div>
                <span className="course-group-badge jade">
                  <i /> {courses.filter((course) => course.group === "ielts").length} Khóa học theo Band
                </span>
                <h3>Khóa học luyện thi IELTS</h3>
                <p>
                  Lộ trình bài bản 5 chặng từ mất gốc hoàn toàn đến chinh phục 6.5+ cả 4 kỹ năng Listening, Reading,
                  Writing và Speaking.
                </p>
              </div>
              <div className="course-group-art" aria-hidden>
                <svg viewBox="0 0 140 120" fill="none">
                  <rect x="6" y="78" width="22" height="32" rx="6" fill="#DCF4E8" />
                  <rect x="33" y="64" width="22" height="46" rx="6" fill="#A7E3C6" />
                  <rect x="60" y="48" width="22" height="62" rx="6" fill="#46C193" />
                  <rect x="87" y="32" width="22" height="78" rx="6" fill="#0D9468" />
                  <rect x="114" y="16" width="22" height="94" rx="6" fill="#0E412F" />
                  <path
                    d="M16 68L44 54L71 38L98 22L125 8"
                    stroke="#FF5A36"
                    strokeWidth="3"
                    strokeLinecap="round"
                    strokeLinejoin="round"
                  />
                  <circle cx="125" cy="8" r="5" fill="#FF5A36" />
                  <text x="125" y="34" textAnchor="middle" fill="#FFFFFF" fontSize="9" fontWeight="700">
                    6.5+
                  </text>
                </svg>
              </div>
            </div>

            <div className="course-group-bottom">
              <p>Chọn nhanh khóa theo Band điểm:</p>
              <div className="course-pills">
                {courses.filter((course) => course.group === "ielts").map((course) => (
                  <button
                    key={course.id}
                    type="button"
                    className={`course-pill${course.isBestSeller ? " is-featured" : ""}`}
                    onClick={() => navigateToCourse(course.id)}
                  >
                    {coursePillLabel(course)}
                  </button>
                ))}
              </div>
              <button type="button" className="course-group-link jade" onClick={() => filterCourses("ielts", true)}>
                Khám phá lộ trình IELTS →
              </button>
            </div>
          </RevealItem>

          <RevealItem className="course-group-card">
            <div className="course-group-top">
              <div>
                <span className="course-group-badge coral">
                  <i /> {courses.filter((course) => course.group === "core").length} Khóa bổ trợ cốt lõi
                </span>
                <h3>Khóa học Tiếng Anh nền tảng</h3>
                <p>
                  Xây gốc vững chắc ngữ pháp và chuẩn hóa phát âm IPA từ đầu, tạo bệ phóng giúp học viên bứt tốc dễ dàng
                  khi bước vào luyện thi IELTS.
                </p>
              </div>
              <div className="course-group-art" aria-hidden>
                <svg viewBox="0 0 140 120" fill="none">
                  <rect x="12" y="18" width="68" height="84" rx="12" fill="#F0FAF5" stroke="#0D9468" strokeWidth="2" />
                  <rect x="24" y="34" width="44" height="7" rx="3.5" fill="#0E412F" />
                  <rect x="24" y="49" width="36" height="6" rx="3" fill="#0D9468" fillOpacity="0.5" />
                  <rect x="24" y="62" width="40" height="6" rx="3" fill="#0D9468" fillOpacity="0.35" />
                  <circle cx="96" cy="68" r="30" fill="#0E412F" />
                  <text x="96" y="65" textAnchor="middle" fill="#FFFFFF" fontSize="13" fontWeight="800">
                    /ɪə/
                  </text>
                  <text x="96" y="80" textAnchor="middle" fill="#6EE7B7" fontSize="9" fontWeight="600">
                    IPA AI
                  </text>
                  <circle cx="118" cy="36" r="10" fill="#FF5A36" />
                  <path
                    d="M114 36l3 3 5-5"
                    stroke="#FFFFFF"
                    strokeWidth="2"
                    strokeLinecap="round"
                    strokeLinejoin="round"
                  />
                </svg>
              </div>
            </div>

            <div className="course-group-bottom">
              <p>Chọn nhanh khóa nền tảng chuyên sâu:</p>
              <div className="course-pills">
                {courses.filter((course) => course.group === "core").map((course) => (
                  <button
                    key={course.id}
                    type="button"
                    className="course-pill is-core"
                    onClick={() => navigateToCourse(course.id)}
                  >
                    {coursePillLabel(course)}
                  </button>
                ))}
              </div>
              <button type="button" className="course-group-link coral" onClick={() => filterCourses("core", true)}>
                Xem khóa nền tảng →
              </button>
            </div>
          </RevealItem>
        </StaggerChildren>

        <div className="course-grid-wrap" id="course-list" ref={gridRef}>
          <FadeUp>
            <div className="course-grid-head">
              <div>
                <h3>Danh sách khóa học chi tiết</h3>
                <p>Bấm vào thẻ khóa học bất kỳ để xem trọn bộ mục tiêu, giáo trình và học phí ưu đãi.</p>
              </div>
              <div className="course-filters" role="tablist" aria-label="Lọc khóa học">
                {FILTERS.map((item) => (
                  <button
                    key={item.id}
                    type="button"
                    role="tab"
                    aria-selected={filter === item.id}
                    className={`course-filter-btn${filter === item.id ? " is-active" : ""}`}
                    onClick={() => filterCourses(item.id)}
                  >
                    {item.label}
                  </button>
                ))}
              </div>
            </div>
          </FadeUp>

          <StaggerChildren className="course-cards" stagger={0.06} delayChildren={0.04}>
            {visibleCourses.map((course) => (
              <RevealItem key={course.id} className="course-card-wrap">
                <article
                  id={`course-card-${course.id}`}
                  className={`course-card${course.isBestSeller ? " is-best" : ""}`}
                  role="link"
                  tabIndex={0}
                  onClick={() => navigateToCourse(course.id)}
                  onKeyDown={(event) => {
                    if (event.key === "Enter" || event.key === " ") {
                      event.preventDefault()
                      navigateToCourse(course.id)
                    }
                  }}
                >
                  <div
                    className={`course-card-cover tone-${course.group}${course.isBestSeller ? " best" : ""}${course.coverUrl ? " has-image" : ""}`}
                    style={
                      course.coverUrl
                        ? { backgroundImage: `url(${course.coverUrl})` }
                        : undefined
                    }
                  >
                    {course.coverUrl ? <span className="course-card-cover-shade" aria-hidden /> : null}
                    {!course.coverUrl ? (
                      <svg className="course-card-cover-art" viewBox="0 0 120 120" aria-hidden>
                        <circle cx="60" cy="60" r="52" fill="currentColor" />
                        <circle
                          cx="60"
                          cy="60"
                          r="34"
                          fill="none"
                          stroke="currentColor"
                          strokeWidth="6"
                        />
                      </svg>
                    ) : null}
                    <div className="course-card-cover-top">
                      <span>{course.groupLabel}</span>
                      {course.isBestSeller ? (
                        <b>★ Best Seller</b>
                      ) : (
                        <em>{course.bandRange}</em>
                      )}
                    </div>
                    <div className="course-card-cover-title">
                      {course.isBestSeller ? (
                        <small>
                          {course.bandRange} • Cam kết văn bản
                        </small>
                      ) : null}
                      <h4>{course.name}</h4>
                    </div>
                  </div>

                  <div className="course-card-body">
                    <p>{course.targetAudience}</p>
                    <ul>
                      {course.cardHighlights.map((item) => (
                        <li key={item}>
                          <span>✓</span>
                          {item}
                        </li>
                      ))}
                    </ul>
                  </div>

                  <div className="course-card-foot">
                    <div className="course-card-meta">
                      <span>{course.duration}</span>
                      <span>{course.classSize}</span>
                    </div>
                    <div className="course-card-cta">
                      <div>
                        <s>{course.originalPrice}</s>
                        <strong>{course.promoPrice}</strong>
                      </div>
                      <button
                        type="button"
                        className={`btn ${course.isBestSeller ? "btn-primary" : "btn-teal"}`}
                        onClick={(event) => {
                          event.stopPropagation()
                          navigateToCourse(course.id)
                        }}
                      >
                        Xem chi tiết khóa học →
                      </button>
                    </div>
                  </div>
                </article>
              </RevealItem>
            ))}
          </StaggerChildren>
        </div>
      </div>
    </section>
  )
}
