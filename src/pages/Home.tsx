"use client"

import { useCallback, useEffect, useState } from "react"
import PainSection from "@/components/landing/PainSection"
import PositioningSection from "@/components/landing/PositioningSection"
import CheckmateSystemSection from "@/components/landing/CheckmateSystemSection"
import AIDemoSection from "@/components/landing/AIDemoSection"
import ScheduleSection from "@/components/landing/ScheduleSection"
import CourseExplorerSection from "@/components/landing/CourseExplorerSection"
import CourseDetailView from "@/components/landing/CourseDetailView"
import PlatformSection from "@/components/landing/PlatformSection"
import ProofSection from "@/components/landing/ProofSection"
import FeedbackSection from "@/components/landing/FeedbackSection"
import TeachersSection from "@/components/landing/TeachersSection"
import CommitmentSection from "@/components/landing/CommitmentSection"
import FinalCTASection from "@/components/landing/FinalCTASection"
import ContactSection from "@/components/landing/ContactSection"
import FAQSection from "@/components/landing/FAQSection"
import { useCourseById, useCourses } from "@/content"

function readCourseIdFromHash() {
  const match = window.location.hash.match(/^#course\/([^/?#]+)/)
  const id = match?.[1] ? decodeURIComponent(match[1]) : null
  return id
}

export default function LandingPage() {
  const courses = useCourses()
  const [activeCourseId, setActiveCourseId] = useState<string | null>(() =>
    typeof window === "undefined" ? null : readCourseIdFromHash()
  )
  const activeCourse = useCourseById(activeCourseId)

  useEffect(() => {
    const syncFromHash = () => setActiveCourseId(readCourseIdFromHash())
    syncFromHash()
    window.addEventListener("hashchange", syncFromHash)
    return () => window.removeEventListener("hashchange", syncFromHash)
  }, [])

  const openCourse = useCallback((courseId: string) => {
    if (!courses.some((course) => course.id === courseId)) return
    window.location.hash = `course/${courseId}`
    setActiveCourseId(courseId)
  }, [courses])

  const backToCourses = useCallback(() => {
    window.location.hash = "courses"
    setActiveCourseId(null)
    requestAnimationFrame(() => {
      document.getElementById("courses")?.scrollIntoView({ behavior: "smooth", block: "start" })
    })
  }, [])

  if (activeCourseId && activeCourse) {
    return (
      <CourseDetailView
        courseId={activeCourseId}
        onBack={backToCourses}
        onOpenCourse={openCourse}
      />
    )
  }

  return (
    <>
      <PainSection />
      <PositioningSection />
      <div hidden>
        <CheckmateSystemSection />
      </div>
      <AIDemoSection />
      <CourseExplorerSection onOpenCourse={openCourse} />
      <ScheduleSection />
      <PlatformSection />
      <ProofSection />
      <FeedbackSection />
      <TeachersSection />
      <CommitmentSection />
      <FinalCTASection />
      <ContactSection />
      <FAQSection />
    </>
  )
}
