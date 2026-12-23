"use client"

import { useState } from "react"
import { Drawer, IconButton } from "@mui/material"
import { Menu, X } from "lucide-react"
import logoFallback from "../assets/logo.png"
import { useLocation } from "react-router"
import { useDialog } from "@/contexts/DialogContext"
import { useAuth } from "@/contexts/AuthContext"
import { useContentSection } from "@/content"

export default function Header() {
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false)
  const { openDialog } = useDialog()
  const { isAuthenticated, login } = useAuth()
  const location = useLocation()
  const header = useContentSection("header")
  const sectionHref = (hash: string) => {
    if (hash.startsWith("/") || hash.startsWith("http")) return hash
    return location.pathname === "/" ? hash : `/${hash}`
  }

  const logoSrc = header.logo_url || logoFallback
  const menuItems = (header.menu_items?.length ? header.menu_items : [])
    .filter((item) => !item.href.endsWith("#system"))
    .map((item) => ({
      label: item.label,
      href: sectionHref(item.href),
    }))

  const closeDrawer = () => setMobileMenuOpen(false)
  const handleAuthAction = () => {
    if (isAuthenticated) {
      window.location.href = `${process.env.DOMAIN_FE}/dashboard`
      return
    }
    login()
  }

  const primaryLabel = isAuthenticated ? header.cta_dashboard : header.cta_login

  return (
    <header className="nav">
      <div className="container">
        <a href={sectionHref("#top")} className="logo" aria-label="IELTS Checkmate">
          <img src={logoSrc} alt="IELTS Checkmate" style={{ height: "32px", width: "auto", display: "block" }} />
        </a>

        <nav className="nav-links">
          {menuItems.map((item) => (
            <a key={item.label} href={item.href}>
              {item.label}
            </a>
          ))}
        </nav>

        <div className="nav-actions">
          <button className="btn btn-outline" type="button" onClick={openDialog}>
            {header.cta_outline}
          </button>
          <a
            className="btn btn-primary"
            href="#login"
            onClick={(event) => {
              event.preventDefault()
              handleAuthAction()
            }}
          >
            {primaryLabel}
          </a>
        </div>

        <IconButton className="mobile-menu" onClick={() => setMobileMenuOpen(true)} aria-label="Mở menu">
          <Menu size={22} />
        </IconButton>
      </div>

      <Drawer
        anchor="right"
        open={mobileMenuOpen}
        onClose={closeDrawer}
        className="nav-mobile-drawer-root"
        sx={{
          zIndex: 10000,
          "& .MuiDrawer-paper": {
            width: "min(320px, 100vw - 32px)",
            border: 0,
            boxShadow: "0 24px 64px rgba(6, 45, 35, 0.18)",
            zIndex: 10001,
          },
        }}
      >
        <div className="nav-mobile-drawer">
          <div className="nav-mobile-header">
            <a href={sectionHref("#top")} onClick={closeDrawer} aria-label="IELTS Checkmate">
              <img src={logoSrc} alt="IELTS Checkmate" className="nav-mobile-logo" />
            </a>
            <button type="button" className="nav-mobile-close" onClick={closeDrawer} aria-label="Đóng menu">
              <X size={20} />
            </button>
          </div>

          <nav className="nav-mobile-links" aria-label="Menu chính">
            {menuItems.map((item) => (
              <a key={item.label} href={item.href} onClick={closeDrawer}>
                {item.label}
              </a>
            ))}
          </nav>

          <div className="nav-mobile-actions">
            <button
              className="btn btn-outline"
              type="button"
              onClick={() => {
                openDialog()
                closeDrawer()
              }}
            >
              {header.cta_outline}
            </button>
            <button
              className="btn btn-primary"
              type="button"
              onClick={() => {
                handleAuthAction()
                closeDrawer()
              }}
            >
              {primaryLabel}
            </button>
          </div>
        </div>
      </Drawer>
    </header>
  )
}
