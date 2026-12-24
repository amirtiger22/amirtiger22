const numberFormatter = new Intl.NumberFormat('fa-IR');
const dateFormatter = new Intl.DateTimeFormat('fa-IR', {
  year: 'numeric',
  month: 'long',
  day: 'numeric',
});

export function formatNumber(value: number): string {
  return numberFormatter.format(value);
}

/** Prices are stored in Toman. */
export function formatPrice(value: number): string {
  return `${numberFormatter.format(Math.round(value))} تومان`;
}

export function formatDate(iso: string): string {
  const date = new Date(iso);
  if (Number.isNaN(date.getTime())) return iso;
  return dateFormatter.format(date);
}

export function toPersianDigits(input: string | number): string {
  return String(input).replace(/\d/g, (digit) => '۰۱۲۳۴۵۶۷۸۹'[Number(digit)]);
}
