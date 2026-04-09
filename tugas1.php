import sys

# Membuat list
a = [1, 2, 3]
b = a  # aliasing

print("Sebelum perubahan:")
print("a =", a)
print("b =", b)

# Mengubah isi list a
a[1] = 99

print("\nSetelah perubahan:")
print("a =", a)
print("b =", b)