export type VehicleStatus = 'available' | 'in_use' | 'maintenance'

export interface Vehicle {
  id: number
  brand: string
  model: string
  plate: string
  modelYear: number
  mileage: number
  dailyRate: string
  status: VehicleStatus
}

export interface VehicleInput {
  brand: string
  model: string
  plate: string
  modelYear: number | null
  mileage: number | null
  dailyRate: string
}
