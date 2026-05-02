import { useEffect, useState } from "react";
import { ToastContainer, toast } from "react-toastify";
import "react-toastify/dist/ReactToastify.css";

function App() {

  const [students, setStudents] = useState([]);
  const [search, setSearch] = useState("");
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetch("http://localhost/WTL/students_api.php")
      .then(res => res.json())
      .then(data => {
        setStudents(data);
        setLoading(false);

        // ✅ SUCCESS TOAST
        toast.success("Students loaded successfully 🎉");
      })
      .catch(err => {
        console.log(err);
        setLoading(false);

        // ❌ ERROR TOAST
        toast.error("Failed to load data ❌");
      });
  }, []);

  const filtered = students.filter(s =>
    (s.name || "").toLowerCase().includes(search.toLowerCase()) ||
    (s.email || "").toLowerCase().includes(search.toLowerCase())
  );

  return (
    <div className="min-h-screen bg-gray-100 p-10 font-sans">

      {/* TOAST CONTAINER */}
      <ToastContainer position="top-right" autoClose={2000} />

      {/* HEADER */}
      <h2 className="text-3xl font-bold text-gray-800 mb-6">
        🎓 Student Management
      </h2>

      {/* SEARCH */}
      <input
        type="text"
        placeholder="🔍 Search student..."
        value={search}
        onChange={(e) => {
          setSearch(e.target.value);

          if(e.target.value.length === 1){
            toast.info("Searching... 🔍");
          }
        }}
        className="p-3 w-72 rounded-lg border mb-6 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-400"
      />

      {/* LOADING */}
      {loading && (
        <p className="text-indigo-500 font-semibold">⏳ Loading data...</p>
      )}

      {/* NO DATA */}
      {!loading && filtered.length === 0 && (
        <p className="text-gray-500">😕 No students found</p>
      )}

      {/* TABLE */}
      {!loading && filtered.length > 0 && (
        <div className="bg-white p-5 rounded-xl shadow-lg">

          <table className="w-full text-center border-collapse">

            <thead className="bg-indigo-500 text-white">
              <tr>
                <th className="p-3">ID</th>
                <th className="p-3">Name</th>
                <th className="p-3">Email</th>
                <th className="p-3">Room</th>
              </tr>
            </thead>

            <tbody>
              {filtered.map((s, index) => (
                <tr key={index} className="border-b hover:bg-gray-100 transition">
                  <td className="p-3">{s.id}</td>
                  <td className="p-3 font-medium">{s.name}</td>
                  <td className="p-3">{s.email}</td>
                  <td className="p-3">
                    {s.room_no 
                      ? <span className="bg-green-100 text-green-700 px-2 py-1 rounded">Allocated</span>
                      : <span className="bg-red-100 text-red-700 px-2 py-1 rounded">Pending</span>
                    }
                  </td>
                </tr>
              ))}
            </tbody>

          </table>

        </div>
      )}

    </div>
  );
}

export default App;