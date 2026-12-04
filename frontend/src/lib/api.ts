import { unwrapApiData, unwrapApiResponse } from "@webina/ui"

import { getApiErrorMessage } from "@/lib/api-helpers"

const API_BASE = process.env.NEXT_PUBLIC_API_URL ?? ""

export type ApiOptions = RequestInit & {
  /** Background writes (e.g. theme preference) must not bounce a signed-out visitor to /login. */
  skipAuthRedirect?: boolean
  json?: unknown
}

export type ApiListPayload<T> = {
  data: T
  meta?: Record<string, unknown> | null
  message?: string | null
}

export class ApiError extends Error {
  status: number
  body: unknown

  constructor(message: string, status: number, body?: unknown) {
    super(message)
    this.name = "ApiError"
    this.status = status
    this.body = body
  }
}

let handlingUnauthorized = false

function redirectToLogin(): void {
  if (typeof window === "undefined" || handlingUnauthorized) return
  const path = window.location.pathname
  if (path.startsWith("/login") || path.startsWith("/setup")) return
  handlingUnauthorized = true
  const next = encodeURIComponent(path + window.location.search)
  window.location.assign(`/login?next=${next}`)
}

async function parseJsonResponse(res: Response): Promise<unknown> {
  const text = await res.text()
  if (!text) return null
  try {
    return JSON.parse(text)
  } catch {
    return null
  }
}

/**
 * Unwrap Webina envelope; when `meta` is present, return `{ data, meta, message }`
 * so list pages can read pagination stats without a second fetch.
 */
export function normalizeApiPayload<T>(payload: unknown): T {
  const unwrapped = unwrapApiResponse<T>(payload)
  if (unwrapped.meta != null) {
    return {
      data: unwrapped.data,
      meta: unwrapped.meta,
      ...(unwrapped.message ? { message: unwrapped.message } : {}),
    } as T
  }
  return unwrapped.data
}

export async function api<T>(path: string, opts: ApiOptions = {}): Promise<T> {
  const headers: HeadersInit = {
    Accept: "application/json",
    "X-Requested-With": "XMLHttpRequest",
    ...(typeof document !== "undefined" && document.documentElement.lang ? { "X-Locale": document.documentElement.lang } : {}),
    ...(opts.json !== undefined ? { "Content-Type": "application/json" } : {}),
    ...(opts.headers ?? {}),
  }

  let res: Response
  try {
    // eslint-disable-next-line @typescript-eslint/no-unused-vars
    const { skipAuthRedirect: _skip, ...init } = opts
    res = await fetch(`${API_BASE}${path}`, {
      ...init,
      headers,
      credentials: "include",
      body:
        opts.json !== undefined
          ? JSON.stringify(opts.json)
          : (opts.body as BodyInit | undefined),
    })
  } catch (err) {
    throw new ApiError(getApiErrorMessage(err), 0)
  }

  if (res.status === 204) {
    return undefined as T
  }

  const data = await parseJsonResponse(res)

  if (!res.ok) {
    if (res.status === 401 && !opts.skipAuthRedirect) {
      redirectToLogin()
    }
    const body = data as { message?: string; errors?: Record<string, unknown> } | null
    const msg = getApiErrorMessage(
      new ApiError(typeof body?.message === "string" ? body.message : `HTTP ${res.status}`, res.status, data),
      body,
    )
    throw new ApiError(msg, res.status, data)
  }

  return normalizeApiPayload<T>(data)
}

/** Fetch a file (CSV export, …) and trigger a browser download. Throws `ApiError`; caller shows the toast. */
export async function apiDownload(path: string, filename: string): Promise<void> {
  let res: Response
  try {
    res = await fetch(`${API_BASE}${path}`, {
      headers: {
        Accept: "text/csv, application/octet-stream, application/json",
        "X-Requested-With": "XMLHttpRequest",
      },
      credentials: "include",
    })
  } catch (err) {
    throw new ApiError(getApiErrorMessage(err), 0)
  }

  if (!res.ok) {
    if (res.status === 401) {
      redirectToLogin()
    }
    const data = await parseJsonResponse(res)
    const body = data as { message?: string; errors?: Record<string, unknown> } | null
    const msg = getApiErrorMessage(
      new ApiError(typeof body?.message === "string" ? body.message : `HTTP ${res.status}`, res.status, data),
      body,
    )
    throw new ApiError(msg, res.status, data)
  }

  const blob = await res.blob()
  const url = URL.createObjectURL(blob)
  const a = document.createElement("a")
  a.href = url
  a.download = filename
  document.body.appendChild(a)
  a.click()
  a.remove()
  setTimeout(() => URL.revokeObjectURL(url), 0)
}

/** Raw unwrap for CRM `{ ok, data }` payloads — does not strip sibling fields. */
export async function apiRaw<T>(path: string, opts: ApiOptions = {}): Promise<T> {
  const headers: HeadersInit = {
    Accept: "application/json",
    "X-Requested-With": "XMLHttpRequest",
    ...(opts.json !== undefined ? { "Content-Type": "application/json" } : {}),
    ...(opts.headers ?? {}),
  }

  let res: Response
  try {
    res = await fetch(`${API_BASE}${path}`, {
      ...opts,
      headers,
      credentials: "include",
      body:
        opts.json !== undefined
          ? JSON.stringify(opts.json)
          : (opts.body as BodyInit | undefined),
    })
  } catch (err) {
    throw new ApiError(getApiErrorMessage(err), 0)
  }

  if (res.status === 204) {
    return undefined as T
  }

  const data = await parseJsonResponse(res)

  if (!res.ok) {
    if (res.status === 401) {
      redirectToLogin()
    }
    const body = data as { message?: string; errors?: Record<string, unknown> } | null
    const msg = getApiErrorMessage(
      new ApiError(typeof body?.message === "string" ? body.message : `HTTP ${res.status}`, res.status, data),
      body,
    )
    throw new ApiError(msg, res.status, data)
  }

  return unwrapApiData<T>(data)
}
