"use client"

import { motion, useInView } from "framer-motion"
import { useEffect, useRef, useState } from "react"
import { useContentSection, type HeroContent } from "@/content"
import CheckmateButton from "./CheckmateButton"
import { FadeUp, TypeWriter, usePrefersReducedMotion } from "./motion"

export default function HeroBanner() {
  const content = useContentSection("hero")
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
              <i /> {content.eyebrow}
            </span>
          </FadeUp>

          <h1 className={reduced ? undefined : "hero-title"}>
            {reduced ? (
              <HeroTitleFull content={content} />
            ) : (
              <>
                <span className="hero-title-sizer" aria-hidden>
                  <HeroTitleFull content={content} />
                </span>
                <span className="hero-title-typed">
                  <TypeWriter
                    as="span"
                    text={content.title_prefix}
                    delay={280}
                    speed={36}
                    showCursor
                    onDone={() => setPrefixDone(true)}
                  />
                  {prefixDone ? (
                    <span className="mark-jade">
                      {markDone ? (
                        content.title_mark
                      ) : (
                        <TypeWriter
                          as="span"
                          text={content.title_mark}
                          speed={36}
                          showCursor
                          onDone={() => setMarkDone(true)}
                        />
                      )}
                    </span>
                  ) : null}
                  {markDone ? (
                    <TypeWriter as="span" text={content.title_suffix} speed={36} showCursor />
                  ) : null}
                </span>
              </>
            )}
          </h1>

          <FadeUp delay={0.12}>
            <p>{content.description}</p>
          </FadeUp>

          <FadeUp delay={0.18}>
            <div className="hero-actions">
              <CheckmateButton variant="primary" href={content.cta_primary_href}>
                {content.cta_primary}
              </CheckmateButton>
              <CheckmateButton variant="ghost" href={content.cta_ghost_href}>
                {content.cta_ghost}
              </CheckmateButton>
            </div>
          </FadeUp>

          <FadeUp delay={0.26}>
            <div className="hero-strip">
              {content.strips.map((strip) => (
                <span key={strip}>
                  <i>✓</i> {strip}
                </span>
              ))}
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
                  <small>{content.board_small}</small>
                  <b>{content.board_title}</b>
                </div>
              </div>
              <div className="mb-goal">
                <span>{content.board_goal_label}</span>
                <strong>{content.board_goal}</strong>
              </div>
            </div>

            <div className="mb-body">
              <div className="mb-skills">
                {content.skills.map((skill, index) => (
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
                    <i /> {content.insight_label}
                  </div>
                  <b>{content.insight_title}</b>
                  <p>{content.insight_body}</p>
                </motion.div>

                <motion.div
                  className="mb-action"
                  initial={reduced ? false : { opacity: 0, y: 16 }}
                  animate={boardReady ? { opacity: 1, y: 0 } : { opacity: 0, y: 16 }}
                  transition={{ delay: reduced ? 0 : 0.82, duration: 0.4 }}
                >
                  <div className="mb-panel-label">
                    <i /> {content.action_label}
                  </div>
                  <b>{content.action_title}</b>
                  <p>{content.action_body}</p>
                </motion.div>
              </div>
            </div>
          </motion.div>
        </div>
      </div>
    </section>
  )
}

function HeroTitleFull({ content }: { content: HeroContent }) {
  return (
    <>
      {content.title_prefix}<span className="mark-jade">{content.title_mark}</span>{content.title_suffix}
    </>
  )
}
