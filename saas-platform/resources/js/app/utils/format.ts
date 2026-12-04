export function formatMoney(amount: number | string | null | undefined, unit = 'تومان'): string {
  if (amount === null || amount === undefined || amount === '') return '—'
  const num = Number(amount)
  if (Number.isNaN(num)) return String(amount)
  const hasFraction = Math.abs(num - Math.trunc(num)) > 0.0001
  const formatted = num.toLocaleString('fa-IR', {
    minimumFractionDigits: hasFraction ? 2 : 0,
    maximumFractionDigits: hasFraction ? 2 : 0,
  })
  return unit ? `${formatted} ${unit}` : formatted
}

export function formatFaNumber(value: number | string | null | undefined): string {
  if (value === null || value === undefined || value === '') return '۰'
  const num = Number(value)
  if (Number.isNaN(num)) return String(value)
  return num.toLocaleString('fa-IR')
}

export function formatDateFa(value: string | null | undefined): string {
  if (!value) return '—'
  const normalized = value.includes('T') ? value : value.replace(' ', 'T')
  const dt = new Date(normalized)
  if (Number.isNaN(dt.getTime())) return value
  try {
    return new Intl.DateTimeFormat('fa-IR', {
      year: 'numeric',
      month: '2-digit',
      day: '2-digit',
      hour: '2-digit',
      minute: '2-digit',
    }).format(dt)
  } catch {
    return value
  }
}

export function translateStatus(status: string | null | undefined): string {
  const map: Record<string, string> = {
    active: 'فعال',
    pending: 'در انتظار',
    suspended: 'تعلیق‌شده',
    expired: 'منقضی‌شده',
    cancelled: 'لغوشده',
    completed: 'موفق',
    failed: 'ناموفق',
    refunded: 'مرجوع‌شده',
    verified: 'تأییدشده',
    'super-admin': 'سوپرادمین',
    admin: 'مدیر',
    staff: 'کارمند',
    customer: 'صاحب رستوران',
  }
  return status ? (map[status] || status) : '—'
}
