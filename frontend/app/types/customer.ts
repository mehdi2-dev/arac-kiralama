
export interface Customer {
  id: number
  fullName: string
  nationalId: string
  phone: string
  email: string
  licenseNumber: string
  birthDate: string
  licenseIssueDate: string
}

export interface CustomerInput {
  fullName: string
  nationalId: string
  phone: string
  email: string
  licenseNumber: string
  birthDate: string
  licenseIssueDate: string
}
