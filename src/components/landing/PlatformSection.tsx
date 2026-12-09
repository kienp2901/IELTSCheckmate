"use client"

import { motion, useInView } from "framer-motion"
import type { ReactNode } from "react"
import { useRef } from "react"
import { useContentSection } from "@/content"
import { FadeUp, RevealItem, StaggerChildren, usePrefersReducedMotion } from "./motion"

const FEATURE_ICONS: Record<string, ReactNode> = {
  "Live Class": (
      <svg fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24" aria-hidden>
        <path
          strokeLinecap="round"
          strokeLinejoin="round"
          d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"
        />
      </svg>
  ),
  "AI Practice": (
      <svg fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24" aria-hidden>
        <path
          strokeLinecap="round"
          strokeLinejoin="round"
          d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"
        />
      </svg>
  ),
  "Skill Tracking": (
      <svg fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24" aria-hidden>
        <path
          strokeLinecap="round"
          strokeLinejoin="round"
          d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
        />
      </svg>
  ),
  "Progress Evaluation": (
      <svg fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24" aria-hidden>
        <path
          strokeLinecap="round"
          strokeLinejoin="round"
          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
        />
      </svg>
  ),
}

export default function PlatformSection() {
  const content = useContentSection("platform")
  const reduced = usePrefersReducedMotion()
  const blockRef = useRef<HTMLDivElement | null>(null)
  const inView = useInView(blockRef, { once: true, amount: 0.35 })

  return (
    <section className="section" id="platform">
      <div className="container">
        <FadeUp>
          <div className="section-head">
            <div className="kicker">{content.kicker}</div>
            <h2>{content.title}</h2>
            <p>{content.description}</p>
          </div>
        </FadeUp>

        <StaggerChildren className="experience" stagger={0.09}>
          {content.features.map((feature) => (
            <RevealItem key={feature.title} className="exp-card">
              <div className={`icon ${feature.tone}`}>{FEATURE_ICONS[feature.title]}</div>
              <h3>{feature.title}</h3>
              <p>{feature.description}</p>
            </RevealItem>
          ))}
        </StaggerChildren>

        <FadeUp delay={0.1}>
          <div className="same-class" ref={blockRef}>
            <div className="same-class-intro">
              <div className="kicker">{content.personalized_kicker}</div>
              <h3>
                {content.personalized_title_line1}
                <br />
                {content.personalized_title_line2}
              </h3>
              <p>{content.personalized_description}</p>
            </div>

            <div className="same-class-students">
              {content.students.map((student, index) => (
                <div key={`${student.name}-${student.tag}`} className={`student${student.tag_class === "jade" ? " student-jade" : ""}`}>
                  <div className="student-head">
                    <strong>{student.name}</strong>
                    <span className={`student-tag student-tag-${student.tag_class}`}>{student.tag}</span>
                  </div>
                  <div className="student-metric">
                    <span>{student.metric}</span>
                    <b>{student.metric_value}</b>
                  </div>
                  <div className="mini-progress">
                    <motion.i
                      initial={reduced ? false : { width: 0 }}
                      animate={inView ? { width: `${student.progress}%` } : { width: 0 }}
                      transition={{ duration: 0.8, delay: 0.15 + index * 0.13, ease: [0.22, 1, 0.36, 1] }}
                    />
                  </div>
                  <ul>
                    {student.items.map((item) => <li key={item}>{item}</li>)}
                  </ul>
                </div>
              ))}
            </div>
          </div>
        </FadeUp>
      </div>
    </section>
  )
}
