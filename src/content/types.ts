import type { Course } from "@/data/courses"

export type MenuLink = { label: string; href: string }

export type HeaderContent = {
  logo_url: string
  cta_outline: string
  cta_login: string
  cta_dashboard: string
  menu_items: MenuLink[]
}

export type HeroContent = {
  eyebrow: string
  title_prefix: string
  title_mark: string
  title_suffix: string
  description: string
  cta_primary: string
  cta_primary_href: string
  cta_ghost: string
  cta_ghost_href: string
  strips: string[]
  skills: { label: string; value: string; tone: string; width: string }[]
  board_small: string
  board_title: string
  board_goal_label: string
  board_goal: string
  insight_label: string
  insight_title: string
  insight_body: string
  action_label: string
  action_title: string
  action_body: string
}

export type PainContent = {
  kicker: string
  title_line1: string
  title_mark: string
  description: string
  cta_label: string
  cta_href: string
  cards: { icon: string; tone: string; title: string; body: string }[]
}

export type PositioningContent = {
  kicker: string
  title_line1: string
  title_line2: string
  description: string
  cards: { badge: string; tone: string; title: string; strong: string; body: string }[]
}

export type SystemContent = {
  kicker: string
  title_line1: string
  title_line2: string
  description: string
  footer: string
  steps: { letter: string; title: string; body: string }[]
}

export type AiDemoSkill = {
  label: string
  score: string
  tone: "up" | "flat" | "down"
  week: string
  focus: string
  target: string
  progress: number
  bottlenecks: string[]
  actions: string[]
  task: string
}

export type AiDemoContent = {
  kicker: string
  title_line1: string
  title_mark: string
  description: string
  cta_label: string
  cta_href: string
  panel_skills_title: string
  panel_skills_hint: string
  panel_bottleneck_title: string
  panel_teacher_title: string
  panel_teacher_sub: string
  panel_actions_label: string
  panel_task_label: string
  panel_footer: string
  skills: Record<"writing" | "speaking" | "listening" | "reading", AiDemoSkill>
}

export type ScheduleContent = {
  kicker: string
  title: string
  description: string
  filters: { label: string; value: string }[]
  rows: {
    level: string
    format: string
    name: string
    date: string
    days: string
    sessionsPerWeek: number
    time: string
    size: string
  }[]
}

export type PlatformContent = {
  kicker: string
  title: string
  description: string
  features: { title: string; tone: string; description: string }[]
  personalized_kicker: string
  personalized_title_line1: string
  personalized_title_line2: string
  personalized_description: string
  students: {
    name: string
    tag: string
    tag_class: string
    metric: string
    metric_value: string
    progress: number
    items: string[]
  }[]
}

export type ProofContent = {
  kicker: string
  title: string
  description: string
  steps: { title: string; desc: string; tone: string }[]
  chart_title: string
  chart_sub: string
  chart_badge: string
  chart_bars: { label: string; score: string; height: string; tone: string }[]
  chart_in: string
  chart_out: string
  sample_title: string
  sample_sub: string
  sample_badge: string
  sample_label: string
  sample_prefix: string
  sample_del_1: string
  sample_ins_1: string
  sample_mid: string
  sample_del_2: string
  sample_ins_2: string
  sample_suffix: string
  sample_note: string
  criteria: { code: string; score: string; highlight: boolean }[]
  stats: { value: string; label: string; color: string }[]
}

export type FeedbackItem = {
  name: string
  location: string
  content: string
  rating: number
  image_url?: string
  avatar?: string
}

export type FeedbackContent = {
  kicker: string
  title: string
  description: string
  items: FeedbackItem[]
}

export type TeacherItem = {
  name: string
  role?: string
  score?: string
  image_url?: string
  image?: string
  profileLink?: string
  sections: { title: string; items: string[] }[]
}

export type TeachersContent = {
  kicker: string
  title: string
  description: string
  items: TeacherItem[]
}

export type CommitmentContent = {
  kicker: string
  title: string
  description: string
  items: string[]
  cta_label: string
  cta_href: string
}

export type FinalCtaContent = {
  kicker: string
  title_line1: string
  title_line2: string
  description: string
  pills: string[]
  cta_label: string
}

export type ContactContent = {
  kicker: string
  title: string
  description: string
  current_band_opts: { value: string; label: string }[]
  target_opts: { value: string; label: string }[]
  pain_opts: string[]
  submit_label: string
}

export type FaqContent = {
  kicker: string
  title: string
  description: string
  items: { q: string; a: string }[]
}

export type FooterContent = {
  logo_url: string
  tagline_1: string
  tagline_2: string
  company: string
  license: string
  col_product_title: string
  col_product: MenuLink[]
  col_support_title: string
  col_support: MenuLink[]
  col_brand_title: string
  col_brand: MenuLink[]
  copyright: string
  bottom_left: string
  bottom_right: string
  zalo_url: string
  messenger_url: string
  chat_bubble: string
}

export type CoursesUiContent = {
  kicker: string
  title: string
  description: string
}

export type CourseDetailHotline = {
  label: string
  phone: string
}

export type CourseDetailMarkedTitle = {
  before: string
  mark: string
  after: string
}

export type CourseDetailBenefitCard = {
  badge: string
  tone: string
  title: string
  desc: string
}

export type CourseDetailContent = {
  core_benefits: string[]
  anchors: { label: string; id: string }[]
  promo_label: string
  promo_listed_prefix: string
  promo_save_label: string
  promo_cta_label: string
  sidebar_hotline_title: string
  sidebar_hotlines: CourseDetailHotline[]
  sidebar_promise_title: string
  sidebar_promise_items: string[]
  missing_message: string
  missing_back: string
  breadcrumb_home: string
  breadcrumb_courses: string
  breadcrumb_back: string
  hero_course_prefix: string
  hero_best_seller: string
  hero_review_suffix: string
  hero_cta_consult: string
  hero_cta_placement: string
  summary_title: string
  summary_rows: { key: string; label: string }[]
  audience_title: CourseDetailMarkedTitle
  outcomes_title: CourseDetailMarkedTitle
  curriculum_title: CourseDetailMarkedTitle
  benefits_title: CourseDetailMarkedTitle
  schedule_title: CourseDetailMarkedTitle
  tuition_title: CourseDetailMarkedTitle
  io_input_label: string
  io_output_label: string
  signs_intro: string
  curriculum_lead: string
  curriculum_objectives_label: string
  curriculum_content_label: string
  materials_title: string
  materials_items: string[]
  benefits_cards: CourseDetailBenefitCard[]
  info_table_title: string
  info_table_rows: { label: string; value: string }[]
  schedule_chip: string
  schedule_register_cta: string
  tuition_standard_pack: string
  tuition_standard_per: string
  tuition_standard_items: string[]
  tuition_standard_cta: string
  tuition_standard_select: string
  tuition_combo_ribbon: string
  tuition_combo_pack: string
  tuition_combo_title: string
  tuition_combo_hint: string
  tuition_combo_discount: string
  tuition_combo_items: string[]
  tuition_combo_cta: string
  tuition_combo_select: string
  tuition_next_fallback: string
  form_kicker: string
  form_title: string
  form_description: string
  form_success_title: string
  form_success_body: string
  form_label_name: string
  form_placeholder_name: string
  form_label_phone: string
  form_placeholder_phone: string
  form_label_course: string
  form_label_class: string
  form_placeholder_class: string
  form_label_note: string
  form_placeholder_note: string
  form_submit: string
  form_submitting: string
  form_validation: string
  form_toast_success: string
  form_toast_error: string
  toast_class_selected: string
  toast_package_selected: string
  sidebar_title: string
  sidebar_badge: string
  sidebar_course_prefix: string
  sidebar_placeholder_name: string
  sidebar_placeholder_phone: string
  sidebar_placeholder_note: string
  sidebar_submit: string
  sidebar_submitting: string
  sidebar_placement_cta: string
  sidebar_success_title: string
  sidebar_success_body: string
  faq_title: string
  related_kicker: string
  related_title: string
  related_view_all: string
  related_next_badge: string
  related_detail_cta: string
  faqs: { q: string; a: string }[]
}

export type ConsultContent = {
  mini_label: string
  title_line1: string
  title_line2: string
  description: string
  badges: string[]
  submit_label: string
  submitting_label: string
  note: string
  time_slots: string[]
  placeholder_name: string
  placeholder_phone: string
  placeholder_email: string
  placeholder_message: string
}

export type LegalContent = {
  title: string
  updated_prefix: string
  updated_date: string
  intro: string
  body_html: string
}

export type LandingContent = {
  meta?: { version?: string }
  header: HeaderContent
  hero: HeroContent
  pain: PainContent
  positioning: PositioningContent
  system: SystemContent
  aidemo: AiDemoContent
  schedule: ScheduleContent
  courses_ui: CoursesUiContent
  courses: Course[]
  course_detail: CourseDetailContent
  consult: ConsultContent
  platform: PlatformContent
  proof: ProofContent
  feedback: FeedbackContent
  teachers: TeachersContent
  commitment: CommitmentContent
  final_cta: FinalCtaContent
  contact: ContactContent
  faq: FaqContent
  terms: LegalContent
  privacy: LegalContent
  footer: FooterContent
}
