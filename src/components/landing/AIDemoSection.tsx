"use client"

import { motion, useInView } from "framer-motion"
import { useRef, useState } from "react"
import { useContentSection } from "@/content"
import CheckmateButton from "./CheckmateButton"
import SectionContainer from "./SectionContainer"
import SectionHead from "./SectionHead"
import { FadeUp, usePrefersReducedMotion } from "./motion"

type SkillKey = "writing" | "speaking" | "listening" | "reading"

const SKILL_ORDER: SkillKey[] = ["writing", "speaking", "listening", "reading"]

export default function AIDemoSection() {
  const content = useContentSection("aidemo")
  const descriptionStrongIndex = content.description.indexOf("Bấm chọn")
  const reduced = usePrefersReducedMotion()
  const ref = useRef<HTMLDivElement | null>(null)
  const inView = useInView(ref, { once: true, amount: 0.25 })
  const [activeSkill, setActiveSkill] = useState<SkillKey>("writing")
  const active = content.skills[activeSkill]

  return (
    <SectionContainer mint id="ai-demo">
      <FadeUp>
        <SectionHead
          kicker={content.kicker}
          title={
            <>
              {content.title_line1}
              <br />
              <span className="mark-coral">{content.title_mark}</span>
            </>
          }
          description={
            descriptionStrongIndex >= 0 ? (
              <>
                {content.description.slice(0, descriptionStrongIndex)}
                <strong>{content.description.slice(descriptionStrongIndex)}</strong>
              </>
            ) : content.description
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
            <h3>{content.panel_skills_title}</h3>
            <span className="demo-hint">{content.panel_skills_hint}</span>
          </div>

          <div className="skill-selector" role="tablist" aria-label={content.panel_skills_hint}>
            {SKILL_ORDER.map((key) => {
              const skill = content.skills[key]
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
            <b>{content.panel_bottleneck_title}</b>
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
              <h3>{content.panel_teacher_title}</h3>
              <p>{content.panel_teacher_sub}</p>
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

          <p className="demo-actions-label">{content.panel_actions_label}</p>
          <ul className="demo-actions" key={`actions-${activeSkill}`}>
            {active.actions.map((item) => (
              <li key={item}>
                <span>✓</span>
                {item}
              </li>
            ))}
          </ul>

          <div className="demo-task">
            <span>{content.panel_task_label}</span>
            <b key={`task-${activeSkill}`}>{active.task}</b>
          </div>

          <div className="demo-footer">
            <span>{content.panel_footer}</span>
            <CheckmateButton variant="primary" href={content.cta_href} className="demo-cta-btn">
              {content.cta_label}
            </CheckmateButton>
          </div>
        </motion.div>
      </div>
    </SectionContainer>
  )
}
