import { AnimatePresence, motion } from "framer-motion"
import { useState } from "react"
import { useContentSection } from "@/content"
import { useDialog } from "@/contexts/DialogContext"
import { FadeUp, usePrefersReducedMotion } from "./motion"

export default function ScheduleSection() {
  const content = useContentSection("schedule")
  const [activeFilter, setActiveFilter] = useState("all")
  const { openDialog } = useDialog()
  const reduced = usePrefersReducedMotion()

  const filteredRows = content.rows.filter((row) => {
    if (activeFilter === "all") return true
    if (activeFilter === "online") return row.format === "online"
    return row.level === activeFilter
  })

  return (
    <section className="section" id="schedule">
      <div className="container">
        <FadeUp>
          <div className="schedule-head-row">
            <div>
              <div className="kicker">{content.kicker}</div>
              <h2>{content.title}</h2>
              <p>{content.description}</p>
            </div>
          </div>
        </FadeUp>

        <FadeUp delay={0.08}>
          <div className="schedule-wrap">
            <div className="schedule-toolbar">
              {content.filters.map((f) => (
                <button
                  key={f.value}
                  className={`filter${activeFilter === f.value ? " active" : ""}`}
                  onClick={() => setActiveFilter(f.value)}
                >
                  {f.label}
                </button>
              ))}
            </div>

            <table className="schedule-table">
              <thead>
                <tr>
                  <th>Khóa học</th>
                  <th>Khai giảng</th>
                  <th>Buổi</th>
                  <th>Ca học</th>
                  <th>Hình thức học</th>
                  <th>Size lớp</th>
                </tr>
              </thead>
              <AnimatePresence mode="wait">
                <motion.tbody
                  key={activeFilter}
                  initial={reduced ? false : { opacity: 0 }}
                  animate={{ opacity: 1 }}
                  exit={reduced ? undefined : { opacity: 0 }}
                  transition={{ duration: 0.15 }}
                >
                  {filteredRows.map((row) => (
                    <tr key={`${row.name}-${row.date}-${row.time}`}>
                      <td>
                        <b>{row.name}</b>
                      </td>
                      <td>{row.date}</td>
                      <td>
                        <b>{row.sessionsPerWeek} buổi/tuần</b>
                        <br />
                        {row.days}
                      </td>
                      <td>{row.time}</td>
                      <td>
                        <span className="badge live">● Học live qua nền tảng</span>
                      </td>
                      <td>{row.size}</td>
                    </tr>
                  ))}
                </motion.tbody>
              </AnimatePresence>
            </table>

            <div className="schedule-more">
              <button className="btn btn-outline" type="button" onClick={openDialog}>
                Xem tất cả lịch khai giảng →
              </button>
            </div>
          </div>
        </FadeUp>
      </div>
    </section>
  )
}
