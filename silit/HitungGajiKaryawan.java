import java.util.Scanner;

public class HitungGajiKaryawan {
    public static void main(String[] args) {
        // Scanner input = new Scanner(System.in);

        // System.out.print("Masukkan nama karyawan : ");
        // String nama = input.nextLine();
        String nama = "Budi";

        // System.out.print("Masukkan gaji pokok   : Rp ");
        // double gajiPokok = input.nextDouble();
        double gajiPokok = 4500000;

        double tunjangan = 0.3 * gajiPokok;
        double totalSebelumPajak = gajiPokok + tunjangan;

        double pajak = 0;
        if (totalSebelumPajak >= 5000000) {
            pajak = 0.1 * gajiPokok;
        }

        double gajiBersih = totalSebelumPajak - pajak;

        System.out.println("\n=== RINCIAN GAJI KARYAWAN ===");
        System.out.println("Nama Karyawan    : " + nama);
        System.out.println("Gaji Pokok       : Rp " + gajiPokok);
        System.out.println("Tunjangan (30%)  : Rp " + tunjangan);
        System.out.println("Total Sebelum Pajak: Rp " + totalSebelumPajak);
        System.out.println("Pajak (10%)      : Rp " + pajak);
        System.out.println("----------------------------");
        System.out.println("Gaji Bersih      : Rp " + gajiBersih);

        // input.close();
    }
}
