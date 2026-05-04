import pandas as pd
from sqlalchemy import create_engine

df = pd.read_excel("muestras.xlsx", skiprows=4, header=None)

# usar fila 1 como encabezado real
df.columns = df.iloc[1]

# eliminar filas basura + encabezados
df = df[2:]

# limpiar nombres columnas
df.columns = df.columns.astype(str)
df.columns = df.columns.str.strip()
df.columns = df.columns.str.replace(" ", "_")
df.columns = df.columns.str.replace("°", "")
df.columns = df.columns.str.replace("/", "_")
df.columns = df.columns.str.replace(r'[^A-Za-z0-9_]', '', regex=True)

# hacer nombres únicos
cols = []
contador = {}

for col in df.columns:
    if col in contador:
        contador[col] += 1
        cols.append(f"{col}_{contador[col]}")
    else:
        contador[col] = 0
        cols.append(col)

df.columns = cols

df = df.dropna(how="all")
df = df.fillna("")
df = df.drop_duplicates()

print(df.head())
print(df.columns.tolist())

engine = create_engine("mysql+pymysql://root:@localhost/laboratorio")

df.to_sql("muestras_suelo", con=engine, if_exists="replace", index=False)

print("Importación completada correctamente")