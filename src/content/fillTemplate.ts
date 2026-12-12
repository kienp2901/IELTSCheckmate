/** Replace `{key}` placeholders in CMS copy. */
export function fillTemplate(template: string, vars: Record<string, string | number | undefined | null>): string {
  return String(template || "").replace(/\{(\w+)\}/g, (_, key: string) => {
    const value = vars[key]
    return value == null ? "" : String(value)
  })
}

export type MarkedTitle = {
  before?: string
  mark?: string
  after?: string
}

export function fillMarkedTitle(title: MarkedTitle | undefined, vars: Record<string, string | number | undefined | null>) {
  return {
    before: fillTemplate(title?.before || "", vars),
    mark: fillTemplate(title?.mark || "", vars),
    after: fillTemplate(title?.after || "", vars),
  }
}
