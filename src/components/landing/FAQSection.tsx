"use client"

import { AnimatePresence, motion } from "framer-motion"
import { useState } from "react"
import { useContentSection } from "@/content"
import { FadeUp, RevealItem, StaggerChildren, usePrefersReducedMotion } from "./motion"

function FaqItem({ q, a }: { q: string; a: string }) {
  const [open, setOpen] = useState(false)
  const reduced = usePrefersReducedMotion()

  return (
    <div className={`faq-item${open ? " open" : ""}`}>
      <button
        type="button"
        className="faq-trigger"
        aria-expanded={open}
        onClick={() => setOpen((v) => !v)}
      >
        <span>{q}</span>
        <span className="faq-icon" aria-hidden>
          {open ? "–" : "+"}
        </span>
      </button>
      <AnimatePresence initial={false}>
        {open ? (
          <motion.div
            className="faq-answer"
            key="answer"
            initial={reduced ? false : { height: 0, opacity: 0 }}
            animate={{ height: "auto", opacity: 1 }}
            exit={reduced ? undefined : { height: 0, opacity: 0 }}
            transition={
              reduced
                ? { duration: 0 }
                : { height: { duration: 0.32, ease: [0.22, 1, 0.36, 1] }, opacity: { duration: 0.22 } }
            }
          >
            <p>{a}</p>
          </motion.div>
        ) : null}
      </AnimatePresence>
    </div>
  )
}

export default function FAQSection() {
  const content = useContentSection("faq")

  return (
    <section className="section">
      <div className="container">
        <FadeUp>
          <div className="section-head left">
            <div className="kicker">{content.kicker}</div>
            <h2>{content.title}</h2>
            <p>{content.description}</p>
          </div>
        </FadeUp>
        <StaggerChildren className="faq" stagger={0.07} delayChildren={0.05}>
          {content.items.map((item, i) => (
            <RevealItem key={i}>
              <FaqItem q={item.q} a={item.a} />
            </RevealItem>
          ))}
        </StaggerChildren>
      </div>
    </section>
  )
}
