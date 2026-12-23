"use client"

import logo from "../assets/logo_checkmate_white.png"
import { useLocation } from "react-router"
import { useContentSection, type MenuLink } from "@/content"
import { useDialog } from "@/contexts/DialogContext"

export default function Footer() {
  const content = useContentSection("footer")
  const { openDialog } = useDialog()
  const location = useLocation()
  const sectionHref = (hash: string) => (location.pathname === "/" ? hash : `/${hash}`)
  const renderLink = (item: MenuLink) => (
    <p key={`${item.label}-${item.href}`}>
      {item.href === "dialog" ? (
        <button type="button" onClick={openDialog}>{item.label}</button>
      ) : (
        <a href={item.href.startsWith("#") ? sectionHref(item.href) : item.href}>{item.label}</a>
      )}
    </p>
  )

  return (
    <footer className="footer">
      <div className="container">
        <div className="footer-grid">
          <div>
            <a className="logo" href={sectionHref("#top")} aria-label="IELTS Checkmate">
              <img src={content.logo_url || logo} alt="IELTS Checkmate" style={{ height: "48px", width: "auto", display: "block" }} />
            </a>
            <div className="footer-tagline">
              <p>{content.tagline_1}</p>
              <p>{content.tagline_2}</p>
            </div>
            <div className="footer-company">
              <strong>{content.company}</strong>
              <p>{content.license}</p>
            </div>
          </div>
          <div>
            <h4>{content.col_product_title}</h4>
            {content.col_product.filter((item) => !item.href.endsWith("#system")).map(renderLink)}
          </div>
          <div>
            <h4>{content.col_support_title}</h4>
            {content.col_support.filter((item) => !item.href.endsWith("#system")).map(renderLink)}
          </div>
          <div>
            <h4>{content.col_brand_title}</h4>
            {content.col_brand.filter((item) => !item.href.endsWith("#system")).map(renderLink)}
            <p>{content.copyright}</p>
          </div>
        </div>
        <div className="footer-bottom">
          <span>{content.bottom_left}</span>
          <span>{content.bottom_right}</span>
        </div>
      </div>
    </footer>
  )
}

