namespace SzallodaCLI
{
    internal class Program
    {
        public class Foglalas
        {
            public string Nev { get; private set; }
            public int Szoba { get; private set; }
            public int FoglalasKezdete { get; private set; }
            public int FoglalasVege { get; private set; }
            public int VendegekSzama { get; private set; }
            public bool Reggeli { get; private set; }

            public Foglalas(string s)
            {
                string[] e = s.Split(';');
                this.Nev = e[0];
                this.Szoba = int.Parse(e[1]);
                this.FoglalasKezdete = int.Parse(e[2]);
                this.FoglalasVege = int.Parse(e[3]);
                this.VendegekSzama = int.Parse(e[4]);
                this.Reggeli = e[5] == "igen";
            }
        }
        public static List<Foglalas> foglalasok = new List<Foglalas>();
        static void Main(string[] args)
        {


            //StreamReader sr = new StreamReader("szobak.txt");
            StreamReader sr = new StreamReader("foglalasok.txt");
            string line = sr.ReadLine();
            while (!sr.EndOfStream)
            {
                foglalasok.Add(new Foglalas(line));
            }
            sr.Close();

            Console.WriteLine("2. feladat");
            Console.WriteLine($"A foglalasok.txt állományban {foglalasok.Count} foglalás adatai találhatóak meg.");

            Console.WriteLine("3. feladat");

            Console.WriteLine("4. feladat");

            Console.WriteLine("5. feladat");

            Console.WriteLine("6. feladat");

            Console.WriteLine("7. feladat");


            StreamWriter sw = new StreamWriter("szamla.txt");
            sw.Write("Good Morning");
            Console.WriteLine("8. feladat");
        }
    }
}
