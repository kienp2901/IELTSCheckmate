"use client"

import {
  createContext,
  useContext,
  useEffect,
  useMemo,
  useState,
  type ReactNode,
} from "react"
import { CONTENT_FALLBACK } from "./fallbacks"
import type { LandingContent } from "./types"

type ContentContextValue = {
  content: LandingContent
  loading: boolean
  error: string | null
}

const ContentContext = createContext<ContentContextValue>({
  content: CONTENT_FALLBACK,
  loading: true,
  error: null,
})

function landingEndpoint() {
  if (typeof window === "undefined") {
    return "/wp-json/checkmate-content/v1/landing"
  }
  return `${window.location.origin}/wp-json/checkmate-content/v1/landing`
}

function hasItems(value: unknown): boolean {
  return Array.isArray(value) && value.length > 0
}

function mergeLanding(remote: Partial<LandingContent> | null): LandingContent {
  if (!remote || typeof remote !== "object") {
    return CONTENT_FALLBACK
  }

  const merged: LandingContent = { ...CONTENT_FALLBACK }

  ;(Object.keys(CONTENT_FALLBACK) as (keyof LandingContent)[]).forEach((key) => {
    const remoteVal = remote[key]
    if (remoteVal == null) return

    if (key === "courses") {
      if (hasItems(remoteVal)) {
        merged.courses = remoteVal as LandingContent["courses"]
      }
      return
    }

    if (key === "schedule") {
      const s = remoteVal as LandingContent["schedule"]
      merged.schedule = {
        ...CONTENT_FALLBACK.schedule,
        ...s,
        filters: hasItems(s?.filters) ? s.filters : CONTENT_FALLBACK.schedule.filters,
        rows: hasItems(s?.rows) ? s.rows : CONTENT_FALLBACK.schedule.rows,
      }
      return
    }

    if (key === "aidemo") {
      const a = remoteVal as LandingContent["aidemo"]
      merged.aidemo = {
        ...CONTENT_FALLBACK.aidemo,
        ...a,
        skills: {
          writing: { ...CONTENT_FALLBACK.aidemo.skills.writing, ...a?.skills?.writing },
          speaking: { ...CONTENT_FALLBACK.aidemo.skills.speaking, ...a?.skills?.speaking },
          listening: { ...CONTENT_FALLBACK.aidemo.skills.listening, ...a?.skills?.listening },
          reading: { ...CONTENT_FALLBACK.aidemo.skills.reading, ...a?.skills?.reading },
        },
      }
      return
    }

    if (key === "platform") {
      const p = remoteVal as LandingContent["platform"]
      merged.platform = {
        ...CONTENT_FALLBACK.platform,
        ...p,
        features: hasItems(p?.features) ? p.features : CONTENT_FALLBACK.platform.features,
        students: hasItems(p?.students) ? p.students : CONTENT_FALLBACK.platform.students,
      }
      return
    }

    if (key === "course_detail") {
      const c = remoteVal as LandingContent["course_detail"]
      const fb = CONTENT_FALLBACK.course_detail
      merged.course_detail = {
        ...fb,
        ...c,
        core_benefits: hasItems(c?.core_benefits) ? c.core_benefits : fb.core_benefits,
        anchors: hasItems(c?.anchors) ? c.anchors : fb.anchors,
        sidebar_hotlines: hasItems(c?.sidebar_hotlines) ? c.sidebar_hotlines : fb.sidebar_hotlines,
        sidebar_promise_items: hasItems(c?.sidebar_promise_items) ? c.sidebar_promise_items : fb.sidebar_promise_items,
        summary_rows: hasItems(c?.summary_rows) ? c.summary_rows : fb.summary_rows,
        materials_items: hasItems(c?.materials_items) ? c.materials_items : fb.materials_items,
        benefits_cards: hasItems(c?.benefits_cards) ? c.benefits_cards : fb.benefits_cards,
        info_table_rows: hasItems(c?.info_table_rows) ? c.info_table_rows : fb.info_table_rows,
        tuition_standard_items: hasItems(c?.tuition_standard_items) ? c.tuition_standard_items : fb.tuition_standard_items,
        tuition_combo_items: hasItems(c?.tuition_combo_items) ? c.tuition_combo_items : fb.tuition_combo_items,
        audience_title: c?.audience_title?.mark || c?.audience_title?.before ? c.audience_title : fb.audience_title,
        outcomes_title: c?.outcomes_title?.mark || c?.outcomes_title?.before ? c.outcomes_title : fb.outcomes_title,
        curriculum_title: c?.curriculum_title?.mark || c?.curriculum_title?.before ? c.curriculum_title : fb.curriculum_title,
        benefits_title: c?.benefits_title?.mark || c?.benefits_title?.before ? c.benefits_title : fb.benefits_title,
        schedule_title: c?.schedule_title?.mark || c?.schedule_title?.before ? c.schedule_title : fb.schedule_title,
        tuition_title: c?.tuition_title?.mark || c?.tuition_title?.before ? c.tuition_title : fb.tuition_title,
        faqs: hasItems(c?.faqs) ? c.faqs : fb.faqs,
      }
      return
    }

    if (key === "consult") {
      const c = remoteVal as LandingContent["consult"]
      merged.consult = {
        ...CONTENT_FALLBACK.consult,
        ...c,
        badges: hasItems(c?.badges) ? c.badges : CONTENT_FALLBACK.consult.badges,
        time_slots: hasItems(c?.time_slots) ? c.time_slots : CONTENT_FALLBACK.consult.time_slots,
      }
      return
    }

    if (key === "feedback") {
      const f = remoteVal as LandingContent["feedback"]
      merged.feedback = {
        ...CONTENT_FALLBACK.feedback,
        ...f,
        items: hasItems(f?.items) ? f.items : CONTENT_FALLBACK.feedback.items,
      }
      return
    }

    if (key === "teachers") {
      const t = remoteVal as LandingContent["teachers"]
      merged.teachers = {
        ...CONTENT_FALLBACK.teachers,
        ...t,
        items: hasItems(t?.items) ? t.items : CONTENT_FALLBACK.teachers.items,
      }
      return
    }

    if (key === "faq") {
      const f = remoteVal as LandingContent["faq"]
      merged.faq = {
        ...CONTENT_FALLBACK.faq,
        ...f,
        items: hasItems(f?.items) ? f.items : CONTENT_FALLBACK.faq.items,
      }
      return
    }

    if (typeof remoteVal === "object" && !Array.isArray(remoteVal)) {
      merged[key] = {
        ...(CONTENT_FALLBACK[key] as object),
        ...(remoteVal as object),
      } as LandingContent[typeof key]
      return
    }

    merged[key] = remoteVal as LandingContent[typeof key]
  })

  return merged
}

export function ContentProvider({ children }: { children: ReactNode }) {
  const [content, setContent] = useState<LandingContent>(CONTENT_FALLBACK)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState<string | null>(null)

  useEffect(() => {
    let cancelled = false
    const controller = new AbortController()

    const url = `${landingEndpoint()}?_=${Date.now()}`
    fetch(url, {
      signal: controller.signal,
      cache: "no-store",
      headers: { "Cache-Control": "no-cache", Pragma: "no-cache" },
    })
      .then(async (res) => {
        if (!res.ok) throw new Error(`HTTP ${res.status}`)
        return res.json()
      })
      .then((data) => {
        if (cancelled) return
        setContent(mergeLanding(data))
        setError(null)
      })
      .catch((err) => {
        if (cancelled || err?.name === "AbortError") return
        setError(err?.message || "Failed to load content")
        setContent(CONTENT_FALLBACK)
      })
      .finally(() => {
        if (!cancelled) setLoading(false)
      })

    return () => {
      cancelled = true
      controller.abort()
    }
  }, [])

  const value = useMemo(
    () => ({ content, loading, error }),
    [content, loading, error]
  )

  return <ContentContext.Provider value={value}>{children}</ContentContext.Provider>
}

export function useLandingContent() {
  return useContext(ContentContext)
}

export function useContentSection<K extends keyof LandingContent>(key: K): LandingContent[K] {
  const { content } = useLandingContent()
  return content[key] ?? CONTENT_FALLBACK[key]
}

export function useCourses() {
  const courses = useContentSection("courses")
  return courses?.length ? courses : CONTENT_FALLBACK.courses
}

export function useCourseById(id: string | null | undefined) {
  const courses = useCourses()
  if (!id) return undefined
  return courses.find((course) => course.id === id)
}
