package bus_booking_chatgpt;

import java.util.Scanner;

public class Main {

	public static void main(String[] args) {
		// TODO Auto-generated method stub
		Scanner scanner = new Scanner(System.in);
		Bus bus = new Bus();
		System.out.println("Bus Details : ");
		bus.busDetails();
		System.out.println("Enter the Bus name..");
		String bus_name = scanner.nextLine();
		int seats_avil=bus.getBusDetails(bus_name);
		System.out.println(bus);
		System.out.println(seats_avil);
		System.out.println("Enter passenger name : ");
		String name = scanner.nextLine();
		System.out.println("Enter the passenger age : ");
		int age = scanner.nextInt();
		Passenger passenger = new Passenger(name,age);
		System.out.println("Passenger Details : ");
		System.out.println(passenger);
		System.out.println("Do you want to reserve or cancel a seat? Enter ('reserve' or 'cancel')");
		String action = scanner.next();
		if(action.equalsIgnoreCase("reserve")) {
			System.out.println("Enter the seat number to reserve : ");
			int numSeats = scanner.nextInt();
			if(bus.checkCapacity(numSeats,seats_avil)) {
				if(bus.reserveSeats(numSeats,passenger,seats_avil)) {
					System.out.println(numSeats+" seat reserved successfully for "+passenger.getName());
				}else {
					System.out.println("Sorry, the seat is already booked");
				}
			}
			else {
				System.out.println("The capacity is only "+seats_avil);
			}
			bus.updateBusDetails(seats_avil,action,bus_name);
			
		}else if(action.equalsIgnoreCase("cancel")) {
			System.out.println("Enter seat number to cancel : ");
			int seatNumber = scanner.nextInt();
			if(bus.cancelSeat(seatNumber,seats_avil)) {
				System.out.println("Seat "+seatNumber+" is cancelled");
			}else {
				System.out.println("Sorry, there is no reservation for seat");
			}
			bus.updateBusDetails(seats_avil,action,bus_name);
		}
		else {
			System.out.println("Invalid action - Enter 'reserve' or 'cancel' ");
		}
		
		scanner.close();

	}

}
