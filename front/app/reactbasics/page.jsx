import Listeppokemon from "./Listeppokemon";
import React from "react";
import Navbar from "./Navbar";
import Search from "./Search";

export default function Page() {
  return (
    <div>
      <Navbar />
      <Search />
      <Listeppokemon />
    </div>
  );
}
