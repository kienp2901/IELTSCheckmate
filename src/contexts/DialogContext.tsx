"use client"

import React, { createContext, useContext, useEffect, useState, ReactNode } from "react"
import ConsultationDialog from "@/components/ConsultationDialog"
import { useAuth } from "@/contexts/AuthContext"
import { goToPlacementTest, isPlacementTestHashLink } from "@/utils/placementTest"

interface DialogContextType {
  openDialog: () => void
  closeDialog: () => void
  openPlacementTest: () => void
}

const DialogContext = createContext<DialogContextType | undefined>(undefined)

function isContactHashLink(anchor: HTMLAnchorElement) {
  const href = anchor.getAttribute("href")
  if (!href) return false
  return href === "#contact" || href.endsWith("#contact")
}

export function DialogProvider({ children }: { children: ReactNode }) {
  const [open, setOpen] = useState(false)
  const { isAuthenticated, user } = useAuth()

  const openDialog = () => setOpen(true)
  const closeDialog = () => setOpen(false)
  const openPlacementTest = () => {
    goToPlacementTest(isAuthenticated ? user : null)
  }

  useEffect(() => {
    const handleClick = (event: MouseEvent) => {
      const target = event.target as HTMLElement | null
      const link = target?.closest("a")
      if (!(link instanceof HTMLAnchorElement)) return

      if (isPlacementTestHashLink(link)) {
        event.preventDefault()
        event.stopPropagation()
        goToPlacementTest(isAuthenticated ? user : null)
        return
      }

      if (!isContactHashLink(link)) return

      event.preventDefault()
      event.stopPropagation()
      setOpen(true)
    }

    document.addEventListener("click", handleClick, true)
    return () => document.removeEventListener("click", handleClick, true)
  }, [isAuthenticated, user])

  return (
    <DialogContext.Provider value={{ openDialog, closeDialog, openPlacementTest }}>
      {children}
      <ConsultationDialog open={open} onClose={closeDialog} />
    </DialogContext.Provider>
  )
}

export function useDialog() {
  const context = useContext(DialogContext)
  if (!context) {
    throw new Error("useDialog must be used within a DialogProvider")
  }
  return context
}
