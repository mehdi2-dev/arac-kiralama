export type RentalStatus = 'active' | 'completed'

export interface Rental {
  id: number
  reservationId: number
  vehiclePlate: string
  startedAt: string
  startMileage: number
  dailyRate: string
  discountRate: number
  status: RentalStatus
  returnedAt: string | null
  endMileage: number | null
  lateFee: string | null
  mileageFee: string | null
  totalPrice: string | null
}


