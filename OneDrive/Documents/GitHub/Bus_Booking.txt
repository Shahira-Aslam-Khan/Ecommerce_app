package bus_booking_chatgpt;

import java.sql.Connection;
import java.sql.DriverManager;
import java.sql.PreparedStatement;
import java.sql.ResultSet;
import java.sql.SQLException;
import java.sql.Statement;

public class Bus {
	Connection con = null;
	PreparedStatement ps = null;
	Statement st = null;
	ResultSet rs = null;
	
	public Bus() {
		super();
	}
	
	public void connection_pass(String pass_name,int pass_age,int no_of_seats) {
		String query = "insert into booking(pass_name,pass_age,no_of_seats) values("+"'"+pass_name+"'"+","+pass_age+","+no_of_seats+")";
		try {
			con = DriverManager.getConnection("jdbc:mysql://localhost:3306/bus_booking", "root", "Eagleraj@72");
            st = con.createStatement();
            rs = st.executeQuery("select * from booking");
            rs.next();
            ps = con.prepareStatement(query);
			int row = ps.executeUpdate();
            if(row>0) {
            	System.out.println("Update successful");
            }
			
		}catch(SQLException se) {
			se.printStackTrace();
		}catch(Exception e) {
			e.printStackTrace();
		}
	}

	public boolean reserveSeats(int numSeats, Passenger passenger,int seats_avil) {
		// TODO Auto-generated method stub
		String pass_name = passenger.getName();
		int pass_age = passenger.getAge();
		System.out.println("Reserving seats for "+pass_name+" "+pass_age);
		if(!is_booked(numSeats,seats_avil)) {
			connection_pass(pass_name,pass_age,numSeats);
			seats_avil-=numSeats;
			return true;
		}
		return false;
	}
	
	public boolean is_booked(int seat_no,int seats_available) {
		if(seat_no<seats_available) {
			try {
				con = DriverManager.getConnection("jdbc:mysql://localhost:3306/bus_booking", "root", "Eagleraj@72");
	            st = con.createStatement();
	            rs = st.executeQuery("select count(no_of_seats) from booking where no_of_seats="+seat_no);
	            rs.next();
	            if(rs.getInt(1)>0) {
	            	return true;
	            }
	            System.out.println(seats_available);
			}catch(SQLException se) {
				se.printStackTrace();
			}catch(Exception e) {
				e.printStackTrace();
			}
		}
		return false;
	}
	

	public boolean cancelSeat(int seatNumber,int seats_avil) {
		// TODO Auto-generated method stub
		if(is_booked(seatNumber,seats_avil)) {
			try {
				con = DriverManager.getConnection("jdbc:mysql://localhost:3306/bus_booking", "root", "Eagleraj@72");
	            st = con.createStatement();
	            ps = con.prepareStatement("delete from booking where no_of_seats="+seatNumber);
	            ps.executeUpdate();
	            return true;
			}catch(SQLException se) {
				se.printStackTrace();
			}catch(Exception e) {
				e.printStackTrace();
			}
		}
		return false;
	}
	
	public void busDetails() {
		try {
			String q1 = "select * from details";
			String q2 = "select count(*) from details";
			con = DriverManager.getConnection("jdbc:mysql://localhost:3306/bus_booking", "root", "Eagleraj@72");
            st = con.createStatement();
            rs = st.executeQuery(q2);
            rs.next();
            int len = rs.getInt(1);
            rs = st.executeQuery(q1);
            for(int i=0;i<len;i++) {
            	rs.next();
            	System.out.println(rs.getString(1)+"............."+rs.getString(2)+"..........."+rs.getInt(3));
            }
		}catch(SQLException se) {
			se.printStackTrace();
		}catch(Exception e) {
			e.printStackTrace();
		}
	}
	public int getBusDetails(String bus_name) {
		try {
			String q1 = "select * from details where bus_no="+"'"+bus_name+"'";
			con = DriverManager.getConnection("jdbc:mysql://localhost:3306/bus_booking", "root", "Eagleraj@72");
            st = con.createStatement();
            rs = st.executeQuery(q1);
            rs.next();
            System.out.println("\nBus Name : "+rs.getString(1)+"\nDriver name : "+rs.getString(2)+"\nSeats available : "+rs.getString(3));
	        return rs.getInt(3);	
		}catch(SQLException se) {
			se.printStackTrace();
		}catch(Exception e) {
			e.printStackTrace();
		}
		return 0;
	}

	public boolean checkCapacity(int seatnum,int seats_avil) {
		if(seatnum<=seats_avil) {
			return true;
		}
		return false;
	}

	public void updateBusDetails(int seats_avil,String action,String bus_name) {
		if(action.equalsIgnoreCase("reserve")) {
			try {
				String q1 = "update details set seats = "+(seats_avil-1)+" where bus_no = "+"'"+bus_name+"'";
				con = DriverManager.getConnection("jdbc:mysql://localhost:3306/bus_booking", "root", "Eagleraj@72");
	            st = con.createStatement();
	            ps = con.prepareStatement(q1);
	            ps.executeUpdate();
			}catch(SQLException se) {
				se.printStackTrace();
			}catch(Exception e) {
				e.printStackTrace();
			}
		}else if(action.equalsIgnoreCase("cancel")) {
			try {
				String q1 = "update details set seats = "+(seats_avil+1)+" where bus_no = "+"'"+bus_name+"'";
				con = DriverManager.getConnection("jdbc:mysql://localhost:3306/bus_booking", "root", "Eagleraj@72");
	            st = con.createStatement();
	            ps = con.prepareStatement(q1);
	            ps.executeUpdate();
			}catch(SQLException se) {
				se.printStackTrace();
			}catch(Exception e) {
				e.printStackTrace();
			}
		}else {
			System.out.println("No updation required");
		}
		
	}


}